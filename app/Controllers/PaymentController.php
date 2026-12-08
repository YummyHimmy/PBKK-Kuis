<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\BookingModel;
use App\Services\PaymentService;

class PaymentController extends BaseController
{
    public function pay(string $code)
    {
        $booking = (new BookingModel())->where('booking_code', $code)->first();
        if (!$booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $service = new PaymentService();
        [$ok, $result] = $service->create((int) $booking['id'], $this->request->getPost('payment_method') ?: 'bank_transfer');
        if (!$ok) {
            return redirect()->back()->with('error', $result);
        }

        // Simulated gateway: immediately mark as paid (sandbox behaviour).
        [$paidOk, $msg] = $service->markPaid((int) $result['payment_id']);
        if (!$paidOk) {
            return redirect()->back()->with('error', $msg);
        }

        return redirect()->to('/customer/bookings/' . $code)->with('success', $msg);
    }

    public function index(): string
    {
        $builder = (new PaymentModel())->withRelations();
        if (session()->get('role_name') === 'organizer') {
            $builder->join('events AS eo', 'eo.id = bookings.event_id')
                ->where('eo.organizer_id', session()->get('user_id'));
        }
        return view('admin/payments/index', [
            'payments' => $builder->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function webhook()
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $signature = service('request')->getHeaderLine('X-Signature');
        $secret = getenv('payment.gatewaySecret') ?: 'sandbox_secret';
        $expected = hash_hmac('sha256', json_encode($payload), $secret);
        $valid = hash_equals($expected, $signature);

        $paymentId = (int) ($payload['payment_id'] ?? 0);
        $service = new PaymentService();
        if ($valid && $paymentId) {
            $service->markPaid($paymentId, true);
        }

        return $this->response->setJSON(['received' => true, 'signature_valid' => $valid]);
    }
}
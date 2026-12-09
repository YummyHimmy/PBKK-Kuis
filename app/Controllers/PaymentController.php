<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\BookingModel;
use App\Services\PaymentService;
use App\Services\MidtransService;

class PaymentController extends BaseController
{
    public function pay(string $code)
    {
        $booking = (new BookingModel())->where('booking_code', $code)->first();
        if (!$booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $service = new PaymentService();

        $midtrans = new MidtransService();
        if ($midtrans->isEnabled()) {
            return $this->payWithMidtrans($booking, $service, $midtrans);
        }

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

    /**
     * Start a Midtrans payment attempt; the booking page then opens the Snap popup.
     */
    private function payWithMidtrans(array $booking, PaymentService $service, MidtransService $midtrans)
    {
        $back = '/customer/bookings/' . $booking['booking_code'];

        [$ok, $result] = $service->create((int) $booking['id'], 'midtrans');
        if (!$ok) {
            return redirect()->to($back)->with('error', $result);
        }

        try {
            $full = (new BookingModel())->withRelations()->where('bookings.id', $booking['id'])->first();
            $token = $midtrans->createSnapToken($full, [
                'payment_reference' => $result['payment_reference'],
                'amount'            => $full['total_amount'],
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans Snap failed: ' . $e->getMessage());
            (new PaymentModel())->update($result['payment_id'], ['payment_status' => 'failed']);
            return redirect()->to($back)->with('error', 'Gagal menghubungi Midtrans. Coba lagi beberapa saat lagi.');
        }

        return redirect()->to($back)->with('snap_token', $token);
    }

    /**
     * Ask Midtrans for the result of this booking's pending payment attempts.
     */
    public function checkStatus(string $code)
    {
        $booking = (new BookingModel())->where('booking_code', $code)->first();
        if (!$booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $back = '/customer/bookings/' . $code;

        $midtrans = new MidtransService();
        if (!$midtrans->isEnabled() || $booking['status'] !== 'pending') {
            return redirect()->to($back);
        }

        $pending = (new PaymentModel())
            ->where('booking_id', $booking['id'])
            ->where('payment_status', 'pending')
            ->orderBy('id', 'DESC')
            ->findAll();
        if ($pending === []) {
            return redirect()->to($back)->with('error', 'Belum ada pembayaran yang menunggu. Klik Bayar Sekarang.');
        }

        $service = new PaymentService();
        $message = '';
        try {
            foreach ($pending as $payment) {
                [$paid, $message] = $service->applyGatewayStatus($payment, $midtrans->getStatus($payment['payment_reference']), true);
                if ($paid) {
                    return redirect()->to($back)->with('success', $message);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans status check failed: ' . $e->getMessage());
            $message = 'Gagal menghubungi Midtrans. Coba lagi beberapa saat lagi.';
        }

        return redirect()->to($back)->with('error', $message);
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
        $midtrans = new MidtransService();
        if ($midtrans->isEnabled()) {
            return $this->midtransNotification($midtrans);
        }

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

    /**
     * Midtrans HTTP notification. The body is never trusted on its own:
     * the signature is checked and the status is confirmed with the Status API.
     */
    private function midtransNotification(MidtransService $midtrans)
    {
        $notification = $this->request->getJSON(true) ?? [];
        $orderId = (string) ($notification['order_id'] ?? '');

        $payment = $orderId !== '' ? (new PaymentModel())->where('payment_reference', $orderId)->first() : null;
        if (!$payment) {
            return $this->response->setStatusCode(404)->setJSON(['received' => false, 'message' => 'Unknown order_id']);
        }

        $signatureValid = $midtrans->isValidSignature($notification);
        if ($midtrans->hasSignatureKey() && !$signatureValid) {
            log_message('error', 'Midtrans notification with invalid signature for ' . $orderId);
            return $this->response->setStatusCode(403)->setJSON(['received' => false, 'message' => 'Invalid signature']);
        }

        try {
            [, $message] = (new PaymentService())->applyGatewayStatus($payment, $midtrans->getStatus($orderId), $signatureValid);
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans notification failed: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['received' => false]);
        }

        return $this->response->setJSON(['received' => true, 'message' => $message]);
    }
}
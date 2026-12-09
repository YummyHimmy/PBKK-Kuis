<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Models\PaymentModel;
use App\Services\BookingService;

class BookingController extends BaseController
{
    public function index(): string
    {
        $model = new BookingModel();
        $bookings = $model->withRelations()
            ->where('user_id', session()->get('user_id'))
            ->orderBy('created_at', 'DESC')
            ->findAll();
        return view('customer/bookings', ['bookings' => $bookings]);
    }

    public function store()
    {
        $rules = [
            'event_id'           => 'required|numeric',
            'ticket_category_id' => 'required|numeric',
            'quantity'           => 'required|numeric|greater_than[0]',
            'attendee_name'      => 'required|min_length[3]',
            'attendee_email'     => 'required|valid_email',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $service = new BookingService();
        [$ok, $result] = $service->create([
            'user_id'            => session()->get('user_id'),
            'event_id'           => (int) $this->request->getPost('event_id'),
            'ticket_category_id' => (int) $this->request->getPost('ticket_category_id'),
            'quantity'           => (int) $this->request->getPost('quantity'),
            'attendee_name'      => $this->request->getPost('attendee_name'),
            'attendee_email'     => $this->request->getPost('attendee_email'),
        ]);

        if (!$ok) {
            return redirect()->back()->withInput()->with('error', $result);
        }

        // Store attendee info for e-ticket issuance.
        session()->set('last_attendee', [
            'name'  => $this->request->getPost('attendee_name'),
            'email' => $this->request->getPost('attendee_email'),
        ]);

        return redirect()->to('/customer/bookings/' . $result['booking_code'])
            ->with('success', 'Booking berhasil dibuat. Selesaikan pembayaran dalam 15 menit.');
    }

    public function show(string $code): string
    {
        $model = new BookingModel();
        $booking = $model->withRelations()->where('booking_code', $code)->first();
        if (!$booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $items = (new BookingItemModel())
            ->select('booking_items.*, ticket_categories.ticket_name')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->where('booking_items.booking_id', $booking['id'])
            ->findAll();
        $payment = (new PaymentModel())->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->first();

        return view('customer/booking-detail', [
            'booking' => $booking,
            'items'   => $items,
            'payment' => $payment,
            'midtrans' => new \App\Services\MidtransService(),
            'snapToken' => session()->getFlashdata('snap_token'),
        ]);
    }

    public function adminIndex(): string
    {
        $builder = (new BookingModel())->withRelations();
        if (session()->get('role_name') === 'organizer') {
            $builder->join('events AS eo', 'eo.id = bookings.event_id')
                ->where('eo.organizer_id', session()->get('user_id'));
        }
        return view('admin/bookings/index', [
            'bookings' => $builder->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }
}
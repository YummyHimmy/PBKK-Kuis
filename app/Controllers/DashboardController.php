<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Models\EventModel;
use App\Models\ETicketModel;
use App\Models\TicketCategoryModel;
use App\Models\CheckInModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function customer(): string
    {
        $userId = session()->get('user_id');
        $bookingModel = new BookingModel();
        $bookings = $bookingModel->withRelations()
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        $stats = [
            'total_bookings' => $bookingModel->where('user_id', $userId)->countAllResults(),
            'paid'           => $bookingModel->where('user_id', $userId)->where('status', 'paid')->countAllResults(),
            'pending'        => $bookingModel->where('user_id', $userId)->where('status', 'pending')->countAllResults(),
        ];

        return view('customer/dashboard', ['bookings' => $bookings, 'stats' => $stats]);
    }

    public function index(): string
    {
        $role = session()->get('role_name');
        $isOrganizer = $role === 'organizer';
        $organizerId = session()->get('user_id');

        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();
        $eventModel   = new EventModel();
        $ticketModel  = new ETicketModel();

        if ($isOrganizer) {
            $paidBookings = $bookingModel
                ->join('events', 'events.id = bookings.event_id')
                ->where('events.organizer_id', $organizerId)
                ->where('bookings.status', 'paid')
                ->countAllResults();
            $totalRevenue = $bookingModel
                ->select('SUM(bookings.total_amount) AS total')
                ->join('events', 'events.id = bookings.event_id')
                ->where('events.organizer_id', $organizerId)
                ->where('bookings.status', 'paid')
                ->get()->getRowArray()['total'] ?? 0;
            $totalEvents = $eventModel->where('organizer_id', $organizerId)->countAllResults();
        } else {
            $paidBookings = $bookingModel->where('status', 'paid')->countAllResults();
            $totalRevenue = $bookingModel
                ->select('SUM(total_amount) AS total')
                ->where('status', 'paid')
                ->get()->getRowArray()['total'] ?? 0;
            $totalEvents = $eventModel->countAllResults();
        }

        $stats = [
            'events'         => $totalEvents,
            'tickets_sold'   => $ticketModel->join('bookings', 'bookings.id = e_tickets.booking_item_id')
                ->where('bookings.status', 'paid')->countAllResults(),
            'transactions'   => $paidBookings,
            'revenue'        => (int) $totalRevenue,
            'users'          => (new UserModel())->countAllResults(),
            'check_ins'      => (new CheckInModel())->countAllResults(),
        ];

        // Sales per day (last 7 days) for chart.
        $sales = $bookingModel
            ->select('DATE(booking_date) AS d, SUM(total_amount) AS total')
            ->where('status', 'paid')
            ->where('booking_date >=', date('Y-m-d', strtotime('-6 days')))
            ->groupBy('d')
            ->findAll();

        $recentQuery = $bookingModel->withRelations();
        $upcomingQuery = $eventModel->withRelations();
        if ($isOrganizer) {
            // Organizers only see bookings and events of their own events.
            $recentQuery->where('events.organizer_id', $organizerId);
            $upcomingQuery->where('events.organizer_id', $organizerId);
        }
        $recentBookings = $recentQuery->orderBy('bookings.created_at', 'DESC')->findAll(8);
        $popularEvents = $upcomingQuery->orderBy('event_date', 'ASC')->findAll(5);

        return view('admin/dashboard', [
            'stats'           => $stats,
            'sales'           => $sales,
            'recentBookings'  => $recentBookings,
            'popularEvents'   => $popularEvents,
            'isOrganizer'     => $isOrganizer,
        ]);
    }
}
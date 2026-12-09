<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Models\EventModel;
use App\Models\ETicketModel;
use App\Models\CheckInModel;

class ReportService
{
    /**
     * Organizer whose events the report is limited to (null = all events, for admin).
     */
    private ?int $organizerId = null;

    /**
     * Build a report dataset by type.
     * @param int|null $organizerId limit the report to this organizer's events (null = all)
     * @return array{headers: array, rows: array}
     */
    public function build(string $type, ?int $organizerId = null): array
    {
        $this->organizerId = $organizerId;

        switch ($type) {
            case 'events':
                return $this->eventsReport();
            case 'sales':
                return $this->salesReport();
            case 'payments':
                return $this->paymentsReport();
            case 'revenue':
                return $this->revenueReport();
            case 'participants':
                return $this->participantsReport();
            case 'attendance':
                return $this->attendanceReport();
            default:
                return ['headers' => [], 'rows' => []];
        }
    }

    private function eventsReport(): array
    {
        $builder = (new EventModel())->withRelations();
        if ($this->organizerId !== null) {
            $builder->where('events.organizer_id', $this->organizerId);
        }
        $rows = $builder->findAll();
        $data = array_map(fn ($e) => [
            $e['event_name'], $e['category_name'], date('d-m-Y', strtotime($e['event_date'])),
            $e['venue'], ucfirst($e['status']),
        ], $rows);
        return ['headers' => ['Nama Acara', 'Kategori', 'Tanggal', 'Lokasi', 'Status'], 'rows' => $data];
    }

    private function salesReport(): array
    {
        $builder = (new BookingModel())->withRelations()->where('bookings.status', 'paid');
        if ($this->organizerId !== null) {
            $builder->where('events.organizer_id', $this->organizerId);
        }
        $rows = $builder->findAll();
        $data = array_map(fn ($b) => [
            $b['booking_code'], $b['customer_name'], $b['event_name'],
            date('d-m-Y', strtotime($b['booking_date'])), number_format($b['total_amount'], 0, ',', '.'),
        ], $rows);
        return ['headers' => ['Kode Booking', 'Pelanggan', 'Acara', 'Tanggal', 'Total (Rp)'], 'rows' => $data];
    }

    private function paymentsReport(): array
    {
        $builder = (new PaymentModel())->withRelations();
        if ($this->organizerId !== null) {
            $builder->join('events', 'events.id = bookings.event_id', 'left')
                ->where('events.organizer_id', $this->organizerId);
        }
        $rows = $builder->findAll();
        $data = array_map(fn ($p) => [
            $p['payment_reference'], $p['booking_code'], $p['payment_method'],
            number_format($p['amount'], 0, ',', '.'), ucfirst($p['payment_status']),
        ], $rows);
        return ['headers' => ['Referensi', 'Booking', 'Metode', 'Jumlah (Rp)', 'Status'], 'rows' => $data];
    }

    private function revenueReport(): array
    {
        $builder = (new EventModel())->withRelations();
        if ($this->organizerId !== null) {
            $builder->where('events.organizer_id', $this->organizerId);
        }
        $rows = $builder->findAll();
        $bookings = (new BookingModel())->where('status', 'paid')->findAll();
        $data = [];
        foreach ($rows as $e) {
            $rev = 0;
            foreach ($bookings as $b) {
                if ((int) $b['event_id'] === (int) $e['id']) {
                    $rev += $b['total_amount'];
                }
            }
            $data[] = [$e['event_name'], date('d-m-Y', strtotime($e['event_date'])), number_format($rev, 0, ',', '.')];
        }
        return ['headers' => ['Acara', 'Tanggal', 'Pendapatan (Rp)'], 'rows' => $data];
    }

    private function participantsReport(): array
    {
        $builder = (new ETicketModel())->withRelations();
        if ($this->organizerId !== null) {
            $builder->where('events.organizer_id', $this->organizerId);
        }
        $rows = $builder->findAll();
        $data = array_map(fn ($t) => [
            $t['ticket_code'], $t['attendee_name'], $t['attendee_email'],
            $t['event_name'], $t['ticket_name'], ucfirst($t['status']),
        ], $rows);
        return ['headers' => ['Kode Tiket', 'Nama Peserta', 'Email', 'Acara', 'Kategori', 'Status'], 'rows' => $data];
    }

    private function attendanceReport(): array
    {
        $builder = (new CheckInModel())
            ->select('check_ins.*, e_tickets.ticket_code, e_tickets.attendee_name, users.name AS officer_name')
            ->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id')
            ->join('users', 'users.id = check_ins.officer_id', 'left');
        if ($this->organizerId !== null) {
            $builder->join('booking_items', 'booking_items.id = e_tickets.booking_item_id', 'left')
                ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id', 'left')
                ->join('events', 'events.id = ticket_categories.event_id', 'left')
                ->where('events.organizer_id', $this->organizerId);
        }
        $rows = $builder->findAll();
        $data = array_map(fn ($c) => [
            $c['ticket_code'], $c['attendee_name'], $c['officer_name'],
            date('d-m-Y H:i', strtotime($c['checkin_time'])),
        ], $rows);
        return ['headers' => ['Kode Tiket', 'Peserta', 'Petugas', 'Waktu Check-in'], 'rows' => $data];
    }
}
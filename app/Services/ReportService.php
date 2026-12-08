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
     * Build a report dataset by type.
     * @return array{headers: array, rows: array}
     */
    public function build(string $type): array
    {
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
        $rows = (new EventModel())->withRelations()->findAll();
        $data = array_map(fn ($e) => [
            $e['event_name'], $e['category_name'], date('d-m-Y', strtotime($e['event_date'])),
            $e['venue'], ucfirst($e['status']),
        ], $rows);
        return ['headers' => ['Nama Acara', 'Kategori', 'Tanggal', 'Lokasi', 'Status'], 'rows' => $data];
    }

    private function salesReport(): array
    {
        $rows = (new BookingModel())->withRelations()->where('bookings.status', 'paid')->findAll();
        $data = array_map(fn ($b) => [
            $b['booking_code'], $b['customer_name'], $b['event_name'],
            date('d-m-Y', strtotime($b['booking_date'])), number_format($b['total_amount'], 0, ',', '.'),
        ], $rows);
        return ['headers' => ['Kode Booking', 'Pelanggan', 'Acara', 'Tanggal', 'Total (Rp)'], 'rows' => $data];
    }

    private function paymentsReport(): array
    {
        $rows = (new PaymentModel())->withRelations()->findAll();
        $data = array_map(fn ($p) => [
            $p['payment_reference'], $p['booking_code'], $p['payment_method'],
            number_format($p['amount'], 0, ',', '.'), ucfirst($p['payment_status']),
        ], $rows);
        return ['headers' => ['Referensi', 'Booking', 'Metode', 'Jumlah (Rp)', 'Status'], 'rows' => $data];
    }

    private function revenueReport(): array
    {
        $rows = (new EventModel())->withRelations()->findAll();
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
        $rows = (new ETicketModel())->withRelations()->findAll();
        $data = array_map(fn ($t) => [
            $t['ticket_code'], $t['attendee_name'], $t['attendee_email'],
            $t['event_name'], $t['ticket_name'], ucfirst($t['status']),
        ], $rows);
        return ['headers' => ['Kode Tiket', 'Nama Peserta', 'Email', 'Acara', 'Kategori', 'Status'], 'rows' => $data];
    }

    private function attendanceReport(): array
    {
        $rows = (new CheckInModel())
            ->select('check_ins.*, e_tickets.ticket_code, e_tickets.attendee_name, users.name AS officer_name')
            ->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id')
            ->join('users', 'users.id = check_ins.officer_id', 'left')
            ->findAll();
        $data = array_map(fn ($c) => [
            $c['ticket_code'], $c['attendee_name'], $c['officer_name'],
            date('d-m-Y H:i', strtotime($c['checkin_time'])),
        ], $rows);
        return ['headers' => ['Kode Tiket', 'Peserta', 'Petugas', 'Waktu Check-in'], 'rows' => $data];
    }
}
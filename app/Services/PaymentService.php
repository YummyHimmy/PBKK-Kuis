<?php

namespace App\Services;

use App\Models\PaymentModel;
use App\Models\BookingModel;
use App\Models\PaymentLogModel;
use App\Models\ActivityLogModel;

class PaymentService
{
    private PaymentModel $payments;
    private BookingModel $bookings;

    public function __construct()
    {
        $this->payments = new PaymentModel();
        $this->bookings = new BookingModel();
    }

    /**
     * Create a payment record for a booking (simulated gateway).
     * Returns [bool, array|string].
     */
    public function create(int $bookingId, string $method): array
    {
        $booking = $this->bookings->find($bookingId);
        if (!$booking) {
            return [false, 'Booking tidak ditemukan.'];
        }
        if ($booking['status'] !== 'pending') {
            return [false, 'Booking tidak dalam status pending.'];
        }
        if (strtotime($booking['expired_at']) < time()) {
            return [false, 'Waktu pembayaran telah habis.'];
        }

        $reference = 'PAY-' . strtoupper(bin2hex(random_bytes(4)));
        $this->payments->insert([
            'booking_id'        => $bookingId,
            'payment_reference' => $reference,
            'payment_method'    => $method,
            'amount'            => $booking['total_amount'],
            'payment_status'    => 'pending',
        ]);
        $paymentId = $this->payments->getInsertID();

        return [true, ['payment_id' => $paymentId, 'payment_reference' => $reference]];
    }

    /**
     * Mark a payment as paid and finalize the booking (simulated success).
     */
    public function markPaid(int $paymentId, bool $signatureValid = true): array
    {
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $payment = $this->payments->find($paymentId);
            if (!$payment) {
                $db->transRollback();
                return [false, 'Pembayaran tidak ditemukan.'];
            }
            if ($payment['payment_status'] === 'paid') {
                $db->transCommit();
                return [true, 'Pembayaran sudah diproses.'];
            }

            $booking = $this->bookings->find($payment['booking_id']);
            if (!$booking || $booking['status'] !== 'pending') {
                $db->transRollback();
                return [false, 'Booking tidak valid untuk pembayaran.'];
            }

            $this->payments->update($paymentId, [
                'payment_status' => 'paid',
                'paid_at'        => date('Y-m-d H:i:s'),
            ]);
            $this->bookings->update($booking['id'], ['status' => 'paid']);

            (new PaymentLogModel())->insert([
                'payment_id'       => $paymentId,
                'gateway_event_id' => 'evt_' . bin2hex(random_bytes(6)),
                'payload'          => json_encode(['payment_id' => $paymentId, 'status' => 'paid']),
                'signature_valid'  => $signatureValid ? 1 : 0,
                'processed_at'     => date('Y-m-d H:i:s'),
            ]);

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return [false, 'Gagal memproses pembayaran.'];
        }

        // Issue e-tickets (separate transaction).
        $ticketService = new TicketService();
        $ticketService->issueForBooking((int) $booking['id']);

        // Email the e-tickets (FR-050). A failed email never undoes the payment.
        (new ETicketMailService())->sendForBooking((int) $booking['id']);

        (new ActivityLogModel())->insert([
            'user_id'     => $booking['user_id'],
            'activity'    => 'payment_paid',
            'description' => 'Payment ' . $payment['payment_reference'] . ' paid',
            'ip_address'  => service('request')->getIPAddress(),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        return [true, 'Pembayaran berhasil. E-ticket telah diterbitkan.'];
    }
}
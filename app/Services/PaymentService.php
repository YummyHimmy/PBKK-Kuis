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
     * Apply a transaction status returned by the Midtrans Status API to one of our payments.
     * Returns [bool paid, string message].
     */
    public function applyGatewayStatus(array $payment, array $status, bool $signatureValid): array
    {
        if (($status['status_code'] ?? '') === '404') {
            return [false, 'Pembayaran belum dibuat di Midtrans. Klik Bayar Sekarang lalu pilih metode pembayaran.'];
        }

        // Keep every gateway result for audit (PRD 11.5).
        (new PaymentLogModel())->insert([
            'payment_id'       => $payment['id'],
            'gateway_event_id' => $status['transaction_id'] ?? null,
            'payload'          => json_encode($status),
            'signature_valid'  => $signatureValid ? 1 : 0,
            'processed_at'     => date('Y-m-d H:i:s'),
        ]);

        // Midtrans refused the request (e.g. a Server Key without the needed permission).
        if (!isset($status['transaction_status'])) {
            $reason = $status['error'] ?? $status['status_message'] ?? 'respons tidak dikenal';
            log_message('error', 'Midtrans status check rejected for ' . $payment['payment_reference'] . ': ' . json_encode($status));
            return [false, 'Status pembayaran belum bisa diperiksa: Midtrans menolak permintaan (' . $reason . ').'];
        }

        // The reference and the amount must match our own records.
        if (($status['order_id'] ?? '') !== $payment['payment_reference']) {
            return [false, 'Referensi transaksi tidak cocok.'];
        }
        if ((int) round((float) ($status['gross_amount'] ?? 0)) !== (int) $payment['amount']) {
            log_message('error', 'Midtrans amount mismatch for ' . $payment['payment_reference']);
            return [false, 'Nominal pembayaran tidak cocok.'];
        }

        $newStatus = MidtransService::mapStatus($status);
        if ($newStatus === 'paid') {
            if (!empty($status['payment_type']) && $payment['payment_status'] !== 'paid') {
                $this->payments->update($payment['id'], ['payment_method' => $status['payment_type']]);
            }
            return $this->markPaid((int) $payment['id'], $signatureValid);
        }
        if (($newStatus === 'failed' || $newStatus === 'expired') && $payment['payment_status'] === 'pending') {
            $this->payments->update($payment['id'], ['payment_status' => $newStatus]);
        }

        return match ($newStatus) {
            'pending' => [false, 'Pembayaran belum diterima. Selesaikan pembayaran, lalu cek status lagi.'],
            'expired' => [false, 'Waktu pembayaran di Midtrans telah habis.'],
            'failed'  => [false, 'Pembayaran gagal atau dibatalkan. Silakan coba bayar lagi.'],
            default   => [false, 'Status pembayaran belum dikenali.'],
        };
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
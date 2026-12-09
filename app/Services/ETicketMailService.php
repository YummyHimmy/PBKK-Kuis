<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\ETicketModel;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Emails the e-tickets of a paid booking as PDF attachments (FR-050).
 * Mail settings come from the email.* keys in .env (e.g. a Mailtrap sandbox).
 */
class ETicketMailService
{
    /**
     * Send one email to the booking's customer with every e-ticket attached.
     * Never throws: a failed email must not undo a successful payment.
     */
    public function sendForBooking(int $bookingId): bool
    {
        try {
            $booking = (new BookingModel())->withRelations()->where('bookings.id', $bookingId)->first();
            if (!$booking || empty($booking['customer_email'])) {
                return false;
            }

            $tickets = (new ETicketModel())->withRelations()
                ->where('booking_items.booking_id', $bookingId)
                ->findAll();
            if ($tickets === []) {
                return false;
            }

            $email = service('email');
            $email->setTo($booking['customer_email']);
            $email->setSubject('E-Ticket ' . $booking['event_name'] . ' - ' . $booking['booking_code']);
            $email->setMessage($this->message($booking, $tickets));

            $qr = new QRCodeService();
            foreach ($tickets as $ticket) {
                $ticket['qr'] = $qr->dataUri($ticket['qr_token']);
                $email->attach($this->renderPdf($ticket), 'attachment', 'e-ticket-' . $ticket['ticket_code'] . '.pdf', 'application/pdf');
            }

            if (!$email->send(false)) {
                log_message('error', 'E-ticket email could not be sent for booking ' . $booking['booking_code']);
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            log_message('error', 'E-ticket email failed for booking #' . $bookingId . ': ' . $e->getMessage());
            return false;
        }
    }

    private function message(array $booking, array $tickets): string
    {
        $lines = [
            'Halo ' . $booking['customer_name'] . ',',
            '',
            'Pembayaran untuk booking ' . $booking['booking_code'] . ' sudah kami terima.',
            'E-ticket Anda terlampir dalam email ini (' . count($tickets) . ' tiket).',
            '',
            'Acara  : ' . $booking['event_name'],
            'Tanggal: ' . date('d M Y', strtotime($booking['event_date'])),
            'Lokasi : ' . $booking['venue'],
            '',
            'Kode tiket:',
        ];
        foreach ($tickets as $t) {
            $lines[] = '- ' . $t['ticket_code'] . ' (' . $t['ticket_name'] . ')';
        }
        $lines[] = '';
        $lines[] = 'Tunjukkan QR Code pada e-ticket kepada petugas saat check-in.';
        $lines[] = 'E-ticket juga tersedia di menu Tiket Saya pada akun TIKETIN Anda.';

        return implode("\n", $lines);
    }

    /**
     * Same PDF as the "download e-ticket" page, returned as a string.
     */
    private function renderPdf(array $ticket): string
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('customer/ticket-pdf', ['ticket' => $ticket]));
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();
        return $dompdf->output();
    }
}

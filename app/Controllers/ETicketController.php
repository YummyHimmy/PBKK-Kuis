<?php

namespace App\Controllers;

use App\Models\ETicketModel;
use App\Models\BookingModel;
use App\Services\QRCodeService;
use Dompdf\Dompdf;
use Dompdf\Options;

class ETicketController extends BaseController
{
    public function index(): string
    {
        $userId = session()->get('user_id');
        $tickets = (new ETicketModel())->withRelations()
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('e_tickets.created_at', 'DESC')
            ->findAll();

        $qr = new QRCodeService();
        foreach ($tickets as &$t) {
            $t['qr'] = $qr->dataUri($t['qr_token']);
        }
        unset($t);

        return view('customer/tickets', ['tickets' => $tickets]);
    }

    public function pdf(string $code)
    {
        $userId = session()->get('user_id');
        $ticket = (new ETicketModel())->withRelations()
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->where('e_tickets.ticket_code', $code)
            ->where('bookings.user_id', $userId)
            ->first();

        if (!$ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $qr = new QRCodeService();
        $ticket['qr'] = $qr->dataUri($ticket['qr_token']);

        $html = view('customer/ticket-pdf', ['ticket' => $ticket]);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();

        $filename = 'e-ticket-' . $code . '.pdf';
        $dompdf->stream($filename, ['Attachment' => true]);
        exit;
    }
}
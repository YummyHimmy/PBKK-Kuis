<?php

namespace App\Controllers;

use App\Models\ETicketModel;
use App\Models\CheckInModel;
use App\Models\EventOfficerModel;
use App\Models\ActivityLogModel;

class ValidationController extends BaseController
{
    public function index(): string
    {
        $role = session()->get('role_name');
        $officerId = session()->get('user_id');

        if ($role === 'officer') {
            $assigned = (new EventOfficerModel())->where('officer_id', $officerId)->findAll();
            $eventIds = array_column($assigned, 'event_id');
        } else {
            $eventIds = null; // admin/organizer can see all
        }

        $builder = (new CheckInModel())
            ->select('check_ins.*, e_tickets.ticket_code, e_tickets.attendee_name, events.event_name, users.name AS officer_name')
            ->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id', 'left')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id', 'left')
            ->join('events', 'events.id = ticket_categories.event_id', 'left')
            ->join('users', 'users.id = check_ins.officer_id', 'left');

        // Limit the history to the events this user may access:
        // officer = assigned events, organizer = own events, admin = all.
        if ($role === 'officer') {
            if ($eventIds === []) {
                $builder->where('1 = 0');
            } else {
                $builder->whereIn('events.id', $eventIds);
            }
        } elseif ($role === 'organizer') {
            $builder->where('events.organizer_id', $officerId);
        }

        $checkIns = $builder->orderBy('check_ins.checkin_time', 'DESC')->findAll(50);

        return view('officer/validation', ['checkIns' => $checkIns, 'eventIds' => $eventIds]);
    }

    public function check()
    {
        $token = trim((string) $this->request->getPost('token'));
        if ($token === '') {
            return $this->response->setJSON(['ok' => false, 'message' => 'Token kosong.'])->setStatusCode(422);
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            // Officers may type the ticket code printed on the e-ticket (e.g. TKT-1A2B3C4D) when a QR cannot be read.
            $isTicketCode = (bool) preg_match('/^TKT-[0-9A-F]{8}$/i', $token);
            $sql = (new ETicketModel())->withRelations()
                ->select('ticket_categories.event_id, events.organizer_id')
                ->where($isTicketCode ? 'e_tickets.ticket_code' : 'e_tickets.qr_token', $isTicketCode ? strtoupper($token) : $token)
                ->builder()
                ->getCompiledSelect();
            $ticket = $db->query($sql . ' FOR UPDATE')->getRowArray();

            if (!$ticket) {
                $db->transRollback();
                return $this->response->setJSON(['ok' => false, 'message' => 'Tiket tidak ditemukan / tidak valid.'])->setStatusCode(404);
            }

            // Officers may only check in tickets for events they are assigned to.
            if (session()->get('role_name') === 'officer') {
                $assigned = (new EventOfficerModel())
                    ->where('officer_id', session()->get('user_id'))
                    ->where('event_id', $ticket['event_id'])
                    ->countAllResults();
                if ($assigned === 0) {
                    $db->transRollback();
                    return $this->response->setJSON(['ok' => false, 'message' => 'Anda tidak ditugaskan untuk acara tiket ini.'])->setStatusCode(403);
                }
            }

            // Organizers may only check in tickets for their own events.
            if (session()->get('role_name') === 'organizer' && (int) $ticket['organizer_id'] !== (int) session()->get('user_id')) {
                $db->transRollback();
                return $this->response->setJSON(['ok' => false, 'message' => 'Tiket ini bukan untuk acara Anda.'])->setStatusCode(403);
            }
            if ($ticket['status'] === 'used') {
                $db->transRollback();
                return $this->response->setJSON(['ok' => false, 'message' => 'Tiket sudah digunakan.'])->setStatusCode(409);
            }
            if ($ticket['status'] !== 'valid') {
                $db->transRollback();
                return $this->response->setJSON(['ok' => false, 'message' => 'Status tiket tidak valid (' . $ticket['status'] . ').'])->setStatusCode(409);
            }

            // Verify payment settled via booking status.
            $booking = (new \App\Models\BookingModel())->find($ticket['booking_id']);
            if (!$booking || $booking['status'] !== 'paid') {
                $db->transRollback();
                return $this->response->setJSON(['ok' => false, 'message' => 'Pembayaran tiket belum terverifikasi.'])->setStatusCode(409);
            }

            (new ETicketModel())->update($ticket['id'], ['status' => 'used']);
            (new CheckInModel())->insert([
                'e_ticket_id'  => $ticket['id'],
                'officer_id'   => session()->get('user_id'),
                'checkin_time' => date('Y-m-d H:i:s'),
                'status'       => 'checked_in',
            ]);
            $db->transCommit();

            (new ActivityLogModel())->insert([
                'user_id'     => session()->get('user_id'),
                'activity'    => 'check_in',
                'description' => 'Checked in ticket ' . $ticket['ticket_code'],
                'ip_address'  => service('request')->getIPAddress(),
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setJSON([
                'ok'      => true,
                'message' => 'Check-in berhasil.',
                'ticket'  => [
                    'code'     => $ticket['ticket_code'],
                    'name'     => $ticket['attendee_name'],
                    'event'    => $ticket['event_name'],
                    'category' => $ticket['ticket_name'],
                ],
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON(['ok' => false, 'message' => 'Kesalahan server.'])->setStatusCode(500);
        }
    }
}
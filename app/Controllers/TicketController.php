<?php

namespace App\Controllers;

use App\Models\TicketCategoryModel;
use App\Models\EventModel;
use App\Models\ActivityLogModel;

class TicketController extends BaseController
{
    public function index(int $eventId): string
    {
        $event = (new EventModel())->find($eventId);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $this->authorizeEvent($event);

        return view('admin/tickets/index', [
            'event'   => $event,
            'tickets' => (new TicketCategoryModel())->where('event_id', $eventId)->findAll(),
        ]);
    }

    public function store(int $eventId)
    {
        $event = (new EventModel())->find($eventId);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $this->authorizeEvent($event);

        (new TicketCategoryModel())->insert([
            'event_id'      => $eventId,
            'ticket_name'   => $this->request->getPost('ticket_name'),
            'price'         => (int) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'max_per_order' => (int) ($this->request->getPost('max_per_order') ?: 10),
            'sale_start'    => $this->request->getPost('sale_start') ?: null,
            'sale_end'      => $this->request->getPost('sale_end') ?: null,
            'status'        => $this->request->getPost('status') ?? 'active',
        ]);
        $this->logActivity('ticket_create', 'Added ticket category for event #' . $eventId);
        return redirect()->to('/admin/ticket-categories/' . $eventId)->with('success', 'Kategori tiket ditambahkan.');
    }

    public function delete(int $eventId, int $id)
    {
        $event = (new EventModel())->find($eventId);
        if ($event) {
            $this->authorizeEvent($event);
        }
        (new TicketCategoryModel())->delete($id);
        $this->logActivity('ticket_delete', 'Deleted ticket category #' . $id);
        return redirect()->to('/admin/ticket-categories/' . $eventId)->with('success', 'Kategori tiket dihapus.');
    }

    private function authorizeEvent(array $event): void
    {
        if (session()->get('role_name') === 'organizer' && (int) $event['organizer_id'] !== (int) session()->get('user_id')) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Anda tidak berhak mengelola tiket acara ini.');
        }
    }

    private function logActivity(string $activity, string $description): void
    {
        (new ActivityLogModel())->insert([
            'user_id'     => session()->get('user_id'),
            'activity'    => $activity,
            'description' => $description,
            'ip_address'  => service('request')->getIPAddress(),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
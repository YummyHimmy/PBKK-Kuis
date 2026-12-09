<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Models\UserModel;

/**
 * Assign ticket officers to an event (admin: all events, organizer: own events).
 */
class EventOfficerController extends BaseController
{
    public function index(int $eventId): string
    {
        $event = $this->findEvent($eventId);

        $assigned = (new EventOfficerModel())
            ->select('event_officers.*, users.name, users.email, users.status')
            ->join('users', 'users.id = event_officers.officer_id')
            ->where('event_officers.event_id', $eventId)
            ->orderBy('users.name', 'ASC')
            ->findAll();

        // Active officers that are not yet assigned to this event.
        $available = (new UserModel())
            ->select('users.id, users.name, users.email')
            ->join('roles', 'roles.id = users.role_id')
            ->where('roles.role_name', 'officer')
            ->where('users.status', 'active');
        $assignedIds = array_column($assigned, 'officer_id');
        if ($assignedIds !== []) {
            $available->whereNotIn('users.id', $assignedIds);
        }

        return view('admin/events/officers', [
            'event'     => $event,
            'assigned'  => $assigned,
            'available' => $available->orderBy('users.name', 'ASC')->findAll(),
        ]);
    }

    public function store(int $eventId)
    {
        $event = $this->findEvent($eventId);
        $back = '/admin/events/' . $eventId . '/officers';
        $officerId = (int) $this->request->getPost('officer_id');

        $officer = (new UserModel())
            ->select('users.id, users.name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.id', $officerId)
            ->where('roles.role_name', 'officer')
            ->where('users.status', 'active')
            ->first();
        if (!$officer) {
            return redirect()->to($back)->with('error', 'Petugas tidak valid atau tidak aktif.');
        }

        $model = new EventOfficerModel();
        $exists = $model->where('event_id', $eventId)->where('officer_id', $officerId)->countAllResults();
        if ($exists > 0) {
            return redirect()->to($back)->with('error', 'Petugas sudah ditugaskan di acara ini.');
        }

        $model->insert([
            'event_id'    => $eventId,
            'officer_id'  => $officerId,
            'assigned_at' => date('Y-m-d H:i:s'),
        ]);
        $this->logActivity('officer_assign', 'Assigned officer ' . $officer['name'] . ' to event: ' . $event['event_name']);
        return redirect()->to($back)->with('success', 'Petugas berhasil ditugaskan.');
    }

    public function delete(int $eventId, int $id)
    {
        $event = $this->findEvent($eventId);
        $model = new EventOfficerModel();
        $row = $model->where('id', $id)->where('event_id', $eventId)->first();
        if (!$row) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $model->delete($id);
        $this->logActivity('officer_unassign', 'Removed officer #' . $row['officer_id'] . ' from event: ' . $event['event_name']);
        return redirect()->to('/admin/events/' . $eventId . '/officers')->with('success', 'Penugasan petugas dihapus.');
    }

    private function findEvent(int $eventId): array
    {
        $event = (new EventModel())->find($eventId);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (session()->get('role_name') === 'organizer' && (int) $event['organizer_id'] !== (int) session()->get('user_id')) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Anda tidak berhak mengelola petugas acara ini.');
        }
        return $event;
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

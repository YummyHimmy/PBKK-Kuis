<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\EventCategoryModel;
use App\Models\TicketCategoryModel;
use App\Models\ActivityLogModel;

class EventController extends BaseController
{
    public function index(): string
    {
        $model = new EventModel();
        $events = $model->publishedList(
            $this->request->getGet('search'),
            $this->request->getGet('category') ? (int) $this->request->getGet('category') : null
        );
        return view('events/index', [
            'events'     => $events,
            'categories' => (new EventCategoryModel())->findAll(),
        ]);
    }

    public function show(string $slug): string
    {
        $event = (new EventModel())->withRelations()->where('slug', $slug)->first();
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $tickets = (new TicketCategoryModel())->where('event_id', $event['id'])->findAll();
        return view('events/show', ['event' => $event, 'tickets' => $tickets]);
    }

    public function manage(): string
    {
        $role = session()->get('role_name');
        $builder = (new EventModel())->withRelations();
        if ($role === 'organizer') {
            $builder->where('events.organizer_id', session()->get('user_id'));
        }
        return view('admin/events/index', [
            'events'     => $builder->orderBy('events.created_at', 'DESC')->findAll(),
            'categories' => (new EventCategoryModel())->findAll(),
        ]);
    }

    public function create()
    {
        $posterError = $this->validatePoster();
        if ($posterError !== null) {
            return redirect()->to('/admin/events')->withInput()->with('error', $posterError);
        }

        $slug = $this->makeSlug($this->request->getPost('event_name'));
        $poster = $this->uploadPoster();

        (new EventModel())->insert([
            'organizer_id' => session()->get('user_id'),
            'category_id'  => $this->request->getPost('category_id'),
            'event_name'   => $this->request->getPost('event_name'),
            'slug'         => $slug,
            'description'  => $this->request->getPost('description'),
            'poster'       => $poster,
            'event_date'   => $this->request->getPost('event_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'venue'        => $this->request->getPost('venue'),
            'address'      => $this->request->getPost('address'),
            'status'       => $this->request->getPost('status') ?? 'published',
        ]);
        $this->logActivity('event_create', 'Created event: ' . $this->request->getPost('event_name'));
        return redirect()->to('/admin/events')->with('success', 'Acara berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $event = (new EventModel())->withRelations()->find($id);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $this->authorizeEvent($event);
        return view('admin/events/edit', [
            'event'      => $event,
            'categories' => (new EventCategoryModel())->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $model = new EventModel();
        $event = $model->find($id);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $this->authorizeEvent($event);

        $posterError = $this->validatePoster();
        if ($posterError !== null) {
            return redirect()->to('/admin/events/' . $id . '/edit')->withInput()->with('error', $posterError);
        }

        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'event_name'  => $this->request->getPost('event_name'),
            'slug'        => $this->makeSlug($this->request->getPost('event_name'), $id),
            'description' => $this->request->getPost('description'),
            'event_date'  => $this->request->getPost('event_date'),
            'start_time'  => $this->request->getPost('start_time'),
            'end_time'    => $this->request->getPost('end_time'),
            'venue'       => $this->request->getPost('venue'),
            'address'     => $this->request->getPost('address'),
            'status'      => $this->request->getPost('status') ?? 'published',
        ];
        $poster = $this->uploadPoster();
        if ($poster) {
            $data['poster'] = $poster;
        }
        $model->update($id, $data);
        $this->logActivity('event_update', 'Updated event: ' . $this->request->getPost('event_name'));
        return redirect()->to('/admin/events')->with('success', 'Acara berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new EventModel();
        $event = $model->find($id);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $this->authorizeEvent($event);
        $model->update($id, ['status' => 'archived']);
        $this->logActivity('event_archive', 'Archived event: ' . $event['event_name']);
        return redirect()->to('/admin/events')->with('success', 'Acara berhasil diarsipkan.');
    }

    private function authorizeEvent(array $event): void
    {
        if (session()->get('role_name') === 'organizer' && (int) $event['organizer_id'] !== (int) session()->get('user_id')) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Anda tidak berhak mengelola acara ini.');
        }
    }

    private function makeSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));
        $model = new EventModel();
        $orig = $slug;
        $i = 1;
        while ($model->where('slug', $slug)->first()) {
            $slug = $orig . '-' . $i++;
        }
        return $slug;
    }

    /**
     * The poster is optional, but when sent it must be a real JPG/PNG/WEBP image of at most 2 MB,
     * so no other kind of file (e.g. a .php script) can end up in the public uploads folder.
     * Returns an error message, or null when the poster is acceptable or absent.
     */
    private function validatePoster(): ?string
    {
        $file = $this->request->getFile('poster');
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $valid = $this->validate([
            'poster' => 'uploaded[poster]|is_image[poster]|mime_in[poster,image/jpeg,image/png,image/webp]|max_size[poster,2048]',
        ]);
        return $valid ? null : 'Poster harus berupa gambar JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.';
    }

    private function uploadPoster(): ?string
    {
        $file = $this->request->getFile('poster');
        if ($file && $file->isValid() && $file->getSize() > 0) {
            $dir = FCPATH . 'uploads/posters';
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            // Extension from the detected file type, not from the uploaded file name.
            $name = 'poster_' . bin2hex(random_bytes(8)) . '.' . ($file->guessExtension() ?: 'jpg');
            $file->move($dir, $name);
            return 'uploads/posters/' . $name;
        }
        return null;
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
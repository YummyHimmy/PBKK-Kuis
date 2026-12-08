<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'events';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'organizer_id', 'category_id', 'event_name', 'slug', 'description', 'poster',
        'event_date', 'start_time', 'end_time', 'venue', 'address', 'status',
    ];

    public function withRelations()
    {
        return $this->select('events.*, event_categories.category_name, users.name AS organizer_name')
            ->join('event_categories', 'event_categories.id = events.category_id', 'left')
            ->join('users', 'users.id = events.organizer_id', 'left');
    }

    public function publishedList(?string $search = null, ?int $categoryId = null)
    {
        $builder = $this->withRelations()->where('events.status', 'published');
        if ($search) {
            $builder->like('events.event_name', $search);
        }
        if ($categoryId) {
            $builder->where('events.category_id', $categoryId);
        }
        return $builder->orderBy('events.event_date', 'ASC')->findAll();
    }
}
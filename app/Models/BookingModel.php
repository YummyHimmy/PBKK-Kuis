<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_code', 'user_id', 'event_id', 'booking_date', 'subtotal',
        'admin_fee', 'discount', 'total_amount', 'status', 'expired_at',
        'attendee_name', 'attendee_email',
    ];

    public function withRelations()
    {
        return $this->select('bookings.*, events.event_name, events.venue, events.event_date, users.name AS customer_name, users.email AS customer_email')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->join('users', 'users.id = bookings.user_id', 'left');
    }
}
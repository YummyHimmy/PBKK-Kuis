<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table         = 'e_tickets';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'booking_item_id', 'ticket_code', 'attendee_name', 'attendee_email',
        'qr_token', 'status', 'issued_at', 'created_at',
    ];

    public function withRelations()
    {
        return $this->select('e_tickets.*, booking_items.booking_id, ticket_categories.ticket_name, events.event_name, events.venue, events.event_date, events.start_time, events.end_time')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id', 'left')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id', 'left')
            ->join('events', 'events.id = ticket_categories.event_id', 'left');
    }
}
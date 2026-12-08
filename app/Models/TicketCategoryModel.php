<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketCategoryModel extends Model
{
    protected $table         = 'ticket_categories';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'event_id', 'ticket_name', 'price', 'quota', 'reserved_qty', 'sold_qty',
        'max_per_order', 'sale_start', 'sale_end', 'status',
    ];

    public function available(int $id)
    {
        $row = $this->find($id);
        if (!$row) {
            return 0;
        }
        return max(0, $row['quota'] - $row['reserved_qty'] - $row['sold_qty']);
    }
}
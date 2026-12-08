<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_id', 'payment_reference', 'payment_method', 'amount',
        'payment_status', 'paid_at',
    ];

    public function withRelations()
    {
        return $this->select('payments.*, bookings.booking_code, users.name AS customer_name')
            ->join('bookings', 'bookings.id = payments.booking_id', 'left')
            ->join('users', 'users.id = bookings.user_id', 'left');
    }
}
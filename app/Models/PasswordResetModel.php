<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table         = 'password_resets';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id', 'token_hash', 'expires_at', 'created_at'];

    /**
     * Find a reset request that matches the plain token and has not expired.
     */
    public function findValid(string $token): ?array
    {
        return $this->where('token_hash', hash('sha256', $token))
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->first();
    }
}

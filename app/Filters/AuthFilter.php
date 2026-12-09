<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $error = self::checkSession();
        if ($error !== null) {
            return redirect()->to('/login')->with('error', $error);
        }
    }

    /**
     * Re-read the logged-in user from the database on every protected request,
     * so a deactivated account is signed out and a role change applies at once
     * (FR-006, FR-007). Returns an error message, or null when the session is valid.
     */
    public static function checkSession(): ?string
    {
        $session = session();
        $userId = $session->get('user_id');
        if (!$userId) {
            return 'Silakan login terlebih dahulu.';
        }

        $user = (new UserModel())->withRole((int) $userId);
        if (!$user || $user['status'] !== 'active') {
            $session->remove(['user_id', 'user_name', 'user_email', 'role_id', 'role_name']);
            return 'Akun Anda nonaktif. Hubungi administrator.';
        }

        $session->set([
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'role_id'    => $user['role_id'],
            'role_name'  => $user['role_name'],
        ]);
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
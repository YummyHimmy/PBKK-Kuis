<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $error = AuthFilter::checkSession();
        if ($error !== null) {
            return redirect()->to('/login')->with('error', $error);
        }

        // Role as currently stored in the database (refreshed by checkSession).
        $role = session()->get('role_name');

        if (is_array($arguments)) {
            $allowed = $arguments;
        } elseif (is_string($arguments) && $arguments !== '') {
            $allowed = array_map('trim', explode(',', $arguments));
        } else {
            $allowed = [];
        }

        if (!in_array($role, $allowed, true)) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
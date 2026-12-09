<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\ActivityLogModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to($this->homeFor(session()->get('role_name')));
        }
        return view('auth/login');
    }

    public function processLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model->findByEmail($this->request->getPost('email'));

        if (!$user || !password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }
        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda nonaktif. Hubungi administrator.');
        }

        $this->setSession($user);
        $this->logActivity('login', 'User login: ' . $user['email']);

        return redirect()->to($this->homeFor($user['role_name']));
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to($this->homeFor(session()->get('role_name')));
        }
        return view('auth/register');
    }

    public function processRegister()
    {
        $rules = [
            'name'            => 'required|min_length[3]',
            'email'           => 'required|valid_email|is_unique[users.email]',
            'password'        => 'required|min_length[6]',
            'password_confirm'=> 'required|matches[password]',
            'phone'           => 'permit_empty',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleModel = new RoleModel();
        $customerRole = $roleModel->where('role_name', 'customer')->first();

        $model = new UserModel();
        $model->insert([
            'role_id'  => $customerRole['id'] ?? 4,
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'phone'    => $this->request->getPost('phone'),
            'status'   => 'active',
        ]);

        $user = $model->findByEmail($this->request->getPost('email'));
        $this->setSession($user);
        $this->logActivity('register', 'User registered: ' . $user['email']);

        return redirect()->to('/customer/dashboard')->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    public function logout()
    {
        $this->logActivity('logout', 'User logout');
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah logout.');
    }

    public function profile(): string
    {
        $model = new UserModel();
        $user  = $model->withRole((int) session()->get('user_id'));
        $logs  = (new ActivityLogModel())
            ->where('user_id', session()->get('user_id'))
            ->orderBy('created_at', 'DESC')
            ->findAll(20);
        return view('customer/profile', ['user' => $user, 'logs' => $logs]);
    }

    public function changePassword()
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model->find((int) session()->get('user_id'));
        if (!$user || !password_verify($this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Password saat ini salah.');
        }
        $model->update($user['id'], ['password' => $this->request->getPost('new_password')]);
        $this->logActivity('change_password', 'User changed password');

        return redirect()->to('/customer/profile')->with('success', 'Password berhasil diubah.');
    }

    /**
     * Landing page for each role after login.
     */
    private function homeFor(?string $role): string
    {
        return match ($role) {
            'admin', 'organizer' => '/admin/dashboard',
            'officer'            => '/officer/validation',
            default              => '/customer/dashboard',
        };
    }

    private function setSession(array $user): void
    {
        $session = session();
        $session->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'user_email'=> $user['email'],
            'role_id'   => $user['role_id'],
            'role_name' => $user['role_name'],
        ]);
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
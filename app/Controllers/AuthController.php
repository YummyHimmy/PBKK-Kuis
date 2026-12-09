<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PasswordResetModel;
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

    public function forgotPassword()
    {
        if (session()->get('user_id')) {
            return redirect()->to($this->homeFor(session()->get('role_name')));
        }
        return view('auth/forgot_password');
    }

    public function processForgotPassword()
    {
        if (!$this->validate(['email' => 'required|valid_email'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->findByEmail($this->request->getPost('email'));
        if ($user && $user['status'] === 'active') {
            $token  = bin2hex(random_bytes(32));
            $resets = new PasswordResetModel();
            // Only the newest link stays valid.
            $resets->where('user_id', $user['id'])->delete();
            $resets->insert([
                'user_id'    => $user['id'],
                'token_hash' => hash('sha256', $token),
                'expires_at' => date('Y-m-d H:i:s', time() + 60 * 60),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $this->sendResetEmail($user, site_url('reset-password/' . $token));
        }

        // Same answer whether or not the email exists, so accounts cannot be probed.
        return redirect()->to('/login')->with('success', 'Jika email terdaftar, link untuk mengatur ulang password telah dikirim. Link berlaku 60 menit.');
    }

    public function resetPassword(string $token)
    {
        if (!(new PasswordResetModel())->findValid($token)) {
            return redirect()->to('/forgot-password')->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
        }
        return view('auth/reset_password', ['token' => $token]);
    }

    public function processResetPassword()
    {
        $token  = (string) $this->request->getPost('token');
        $resets = new PasswordResetModel();
        $reset  = $resets->findValid($token);
        if (!$reset) {
            return redirect()->to('/forgot-password')->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
        }

        $rules = [
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->update($reset['user_id'], ['password' => $this->request->getPost('password')]);
        // A link can only be used once.
        $resets->where('user_id', $reset['user_id'])->delete();

        return redirect()->to('/login')->with('success', 'Password berhasil diatur ulang. Silakan masuk dengan password baru.');
    }

    private function sendResetEmail(array $user, string $link): void
    {
        if (ENVIRONMENT === 'development') {
            // Lets the feature be tested without a mail server.
            log_message('info', 'Password reset link for {email}: {link}', ['email' => $user['email'], 'link' => $link]);
        }

        try {
            $email = service('email');
            $email->setTo($user['email']);
            $email->setSubject('Atur ulang password TIKETIN');
            $email->setMessage(
                "Halo {$user['name']},\n\n"
                . "Kami menerima permintaan untuk mengatur ulang password akun TIKETIN Anda.\n"
                . "Buka link berikut untuk membuat password baru (berlaku 60 menit):\n\n"
                . $link . "\n\n"
                . "Abaikan email ini jika Anda tidak meminta reset password."
            );
            if (!$email->send(false)) {
                log_message('error', 'Password reset email could not be sent to ' . $user['email']);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Password reset email failed: ' . $e->getMessage());
        }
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
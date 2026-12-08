<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\ActivityLogModel;

class UserController extends BaseController
{
    public function index(): string
    {
        $users = (new UserModel())->select('users.*, roles.role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();
        return view('admin/users/index', [
            'users' => $users,
            'roles' => (new RoleModel())->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role_id'  => 'required|numeric',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        (new UserModel())->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'phone'    => $this->request->getPost('phone'),
            'role_id'  => $this->request->getPost('role_id'),
            'status'   => 'active',
        ]);
        $this->log('user_create', 'Created user: ' . $this->request->getPost('email'));
        return redirect()->to('/admin/users')->with('success', 'Pengguna ditambahkan.');
    }

    public function update(int $id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'role_id' => $this->request->getPost('role_id'),
        ];
        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }
        $model->update($id, $data);
        $this->log('user_update', 'Updated user #' . $id);
        return redirect()->to('/admin/users')->with('success', 'Pengguna diperbarui.');
    }

    public function toggle(int $id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        $model->update($id, ['status' => $user['status'] === 'active' ? 'inactive' : 'active']);
        $this->log('user_toggle', 'Toggled status user #' . $id);
        return redirect()->to('/admin/users')->with('success', 'Status pengguna diperbarui.');
    }

    private function log(string $activity, string $description): void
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
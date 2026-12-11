<?php
namespace App\Controllers;

use App\Models\UserModel;

class Admin extends BaseController
{
    public function users()
    {
        $userModel = new UserModel();

        $data = [
            'title' => 'User Management',
            'users' => $userModel
                ->orderBy('id', 'DESC')
                ->findAll(),
        ];

        return view('templates/header', $data)
            . view('admin/users', $data)
            . view('templates/footer');
    }

public function updateRole($id)
{
    $userModel = new \App\Models\UserModel();

    $user = $userModel->find($id);

    if (!$user) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $role = $this->request->getPost('role');

    $allowedRoles = ['reader', 'author', 'editor', 'admin'];

    if (!in_array($role, $allowedRoles, true)) {
        return redirect()->to('/admin/users')
            ->with('error', 'Invalid role selected.');
    }

    // Prevent an administrator from changing their own role.
    if ((int) $id === (int) session()->get('user_id')) {
        return redirect()->to('/admin/users')
            ->with('error', 'You cannot change your own role.');
    }

    $userModel->update($id, ['role' => $role]);

    return redirect()->to('/admin/users')
        ->with('message', 'User role updated successfully.');
}

public function toggleStatus($id)
{
    $userModel = new \App\Models\UserModel();

    $user = $userModel->find($id);

    if (!$user) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Prevent administrators from deactivating their own account.
    if ((int) $id === (int) session()->get('user_id')) {
        return redirect()->to('/admin/users')
            ->with('error', 'You cannot change your own account status.');
    }

    $newStatus = ((int) $user['is_active'] === 1) ? 0 : 1;

    $userModel->update($id, [
        'is_active' => $newStatus
    ]);

    return redirect()->to('/admin/users')
        ->with('message', 'Account status updated successfully.');
}


    }

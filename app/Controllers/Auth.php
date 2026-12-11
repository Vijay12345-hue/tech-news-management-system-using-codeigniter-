<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        return view('templates/header', [
            'title' => 'Create Account'
        ])
        . view('auth/register')
        . view('templates/footer');
    }

    public function store()
    {
        helper('form');

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $users = new UserModel();

        $users->insert([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password_hash' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'reader',
            'is_active' => 1,
        ]);

        return redirect()->to('/login')
            ->with('message', 'Account created successfully. Please log in.');
    }

    public function login()
    {
        return view('templates/header', [
            'title' => 'Login'
        ])
        . view('auth/login')
        . view('templates/footer');
    }

    public function authenticate()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $users = new UserModel();

        $user = $users->where(
            'email',
            $this->request->getPost('email')
        )->first();

        if (
            ! $user ||
            ! password_verify(
                $this->request->getPost('password'),
                $user['password_hash']
            ) ||
            (int) $user['is_active'] !== 1
        ) {
            return redirect()->back()
                ->with('error', 'Invalid credentials or inactive account.');
        }

        session()->regenerate();

        session()->set([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'user_role' => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('message', 'You have been logged out.');
    }
}

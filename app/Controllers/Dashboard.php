<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'User Dashboard',
            'name' => session()->get('user_name'),
            'email' => session()->get('user_email'),
            'role' => session()->get('user_role'),
        ];

        return view('templates/header', $data)
            . view('dashboard/index', $data)
            . view('templates/footer');
    }
}

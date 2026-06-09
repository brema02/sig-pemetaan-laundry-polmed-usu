<?php
namespace App\Controllers;
use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login() 
    { 
        if (session()->get('admin_isLoggedIn')) return redirect()->to('/admin/dashboard');
        return view('auth/login'); 
    }

    public function processLogin()
    {
        $username = $this->request->getPost('username'); 
        $password = $this->request->getPost('password');
        $adminModel = new AdminModel();

        $admin = $adminModel->where('username', $username)->first();
        if ($admin && password_verify($password, $admin['password'])) {
            session()->set([
                'admin_isLoggedIn' => true,
                'admin_id'         => $admin['id']
            ]);
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau Password Admin salah!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
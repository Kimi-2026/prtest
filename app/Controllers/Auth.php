<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        $session   = session();
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)
                          ->where('password', $password)
                          ->first();

        if ($user) {
            $session->set([
                'username'   => $user['username'],
                'isLoggedIn' => true,
            ]);

            return redirect()->to(site_url('welcome'));
        }

        return redirect()->to(site_url('auth/login'))->with('error', 'Nama pengguna atau kata laluan tidak sah');
    }

        public function welcome()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to(site_url('auth/login'));
        }

        return view('welcome');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('auth/login'));
    }
}
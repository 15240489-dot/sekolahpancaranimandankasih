<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        // Jika sudah login, redirect sesuai role
        if (session()->get('logged_in')) {
            return redirect()->to(strtolower(session()->get('role')) == 'admin' ? '/admin' : '/guru');
        }
        
        return view('auth/login');
    }

    public function doLogin()
    {
        $username = trim($this->request->getPost('username') ?? '');
        $password = trim($this->request->getPost('password') ?? '');

        // Autentikasi Menggunakan Database (Bcrypt or Plain password fallback)
        $penggunaModel = new \App\Models\PenggunaModel();
        $user = $penggunaModel->where('username', $username)->first();

        if ($user && (password_verify($password, $user['password']) || $password === ($user['password_plain'] ?? ''))) {
            session()->set([
                'id_user'     => $user['id_pengguna'],
                'id_pengguna' => $user['id_pengguna'],
                'username'    => $user['username'],
                'role'        => strtolower($user['role']), // 'admin' atau 'guru'
                'logged_in'   => true
            ]);

            if (strtolower($user['role']) == 'admin') {
                return redirect()->to('/admin');
            } else {
                return redirect()->to('/guru');
            }
        }

        // Dummy Login (Fallback untuk kemudahan Preview)
        if ($username == 'admin' && $password == 'admin123') {
            session()->set([
                'id_user'     => 1,
                'id_pengguna' => 1,
                'username'    => 'admin',
                'role'        => 'admin',
                'logged_in'   => true
            ]);
            return redirect()->to('/admin');
        } elseif ($username == 'guru' && $password == 'guru123') {
            session()->set([
                'id_user'     => 2,
                'id_pengguna' => 2,
                'username'    => 'guru',
                'role'        => 'guru',
                'logged_in'   => true
            ]);
            return redirect()->to('/guru');
        }

        return redirect()->back()->with('error', 'Username atau Password salah!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login');
    }
}

<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    // Menampilkan form login
    public function login()
    {
        // Sudah login? Langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to(site_url('admin/dashboard'));
        }

        return view('auth/login');
    }

    // Memproses kiriman form login
    public function attemptLogin(): RedirectResponse
    {
        // getPost() membaca data $_POST dari form
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->cariByEmail($email);

        // password_verify() mencocokkan password ketikan dengan hash di database
        if ($user === null || ! password_verify($password, $user['password'])) {
            // Pesan dibuat sama agar orang tidak bisa menebak email mana yang terdaftar
            return redirect()->to(site_url('login'))
                ->with('error', 'Email atau password salah.')
                ->with('email', $email);
        }

        // Ganti ID session setelah login (mencegah session fixation)
        session()->regenerate();

        // Data ini tersimpan di server selama admin login; password tidak ikut disimpan
        session()->set([
            'user_id'    => $user['id'],
            'nama'       => $user['nama'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to(site_url('admin/dashboard'))
            ->with('sukses', 'Login berhasil. Selamat datang, ' . $user['nama'] . '.');
    }

    // Keluar: hapus data session lalu kembali ke halaman login
    public function logout(): RedirectResponse
    {
        session()->remove(['user_id', 'nama', 'role', 'isLoggedIn']);
        session()->regenerate(true);

        return redirect()->to(site_url('login'))->with('sukses', 'Anda sudah logout.');
    }
}

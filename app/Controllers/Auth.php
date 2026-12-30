<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    // Menampilkan halaman login
    public function login(): string
    {
        return view('auth/login');
    }

    // Autentikasi belum dibuat. Nanti cek email & password ke database di sini.
    public function proses(): RedirectResponse
    {
        return redirect()->to(site_url('login'))
            ->with('pesan', 'Login belum aktif, menunggu tahap database.');
    }
}

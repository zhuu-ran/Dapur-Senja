<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    // Dijalankan SEBELUM controller: yang belum login ditolak
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to(site_url('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    // Dijalankan sesudah controller: tidak dipakai
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

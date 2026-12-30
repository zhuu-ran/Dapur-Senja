<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Reservasi extends BaseController
{
    // URL /reservasi langsung diarahkan ke bagian form di beranda
    public function index(): RedirectResponse
    {
        return redirect()->to(site_url('/') . '#book-a-table');
    }

    // Menerima kiriman form. Belum disimpan ke database (tahap berikutnya).
    public function simpan(): RedirectResponse
    {
        // getPost() = cara CI4 membaca $_POST (data yang dikirim form)
        $nama = (string) $this->request->getPost('name');

        // with() menyimpan pesan sementara (flashdata), hanya tampil sekali
        return redirect()->to(site_url('/') . '#book-a-table')
            ->with('pesan', "Terima kasih {$nama}. Ini masih tampilan contoh, reservasi belum disimpan.");
    }
}

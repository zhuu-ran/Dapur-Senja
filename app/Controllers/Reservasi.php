<?php

namespace App\Controllers;

use App\Models\ReservasiModel;
use CodeIgniter\HTTP\RedirectResponse;

class Reservasi extends BaseController
{
    // URL /reservasi langsung diarahkan ke bagian form di beranda
    public function index(): RedirectResponse
    {
        return redirect()->to(site_url('/') . '#book-a-table');
    }

    // Validasi kiriman form lalu simpan ke tabel reservasi
    public function simpan(): RedirectResponse
    {
        $tujuan = redirect()->to(site_url('/') . '#book-a-table');

        // nama input form => [label, aturan]
        $kolom = [
            'name'    => ['Nama', 'required|max_length[100]'],
            'email'   => ['Email', 'required|valid_email|max_length[150]'],
            'phone'   => ['Nomor HP', 'required|regex_match[/^[0-9+\-\s]+$/]|min_length[8]|max_length[20]'],
            'date'    => ['Tanggal', 'required|valid_date[Y-m-d]'],
            'time'    => ['Jam', 'required|valid_date[H:i]'],
            'people'  => ['Jumlah tamu', 'required|is_natural_no_zero|less_than_equal_to[100]'],
            'message' => ['Catatan', 'permit_empty|max_length[500]'],
        ];
        $pesan = [
            'required'           => '{field} wajib diisi.',
            'valid_email'        => 'Format email tidak valid.',
            'valid_date'         => 'Format {field} tidak valid.',
            'regex_match'        => '{field} hanya boleh angka, spasi, + atau -.',
            'min_length'         => '{field} minimal {param} karakter.',
            'max_length'         => '{field} maksimal {param} karakter.',
            'is_natural_no_zero' => '{field} harus angka lebih dari 0.',
            'less_than_equal_to' => '{field} maksimal {param}.',
        ];
        $aturan = [];
        foreach ($kolom as $nama => [$label, $rules]) {
            $aturan[$nama] = ['label' => $label, 'rules' => $rules, 'errors' => $pesan];
        }

        if (! $this->validate($aturan)) {
            return $tujuan->withInput()->with('errors', $this->validator->getErrors());
        }

        $input = $this->validator->getValidated();

        // Waktu reservasi tidak boleh sudah lewat (acuan WIB)
        $sekarang = new \DateTime('now', new \DateTimeZone('Asia/Jakarta'));
        if ($input['date'] . ' ' . $input['time'] < $sekarang->format('Y-m-d H:i')) {
            return $tujuan->withInput()->with('errors', ['Tanggal dan jam reservasi sudah lewat.']);
        }

        // Status ditentukan di server, bukan dari form
        $tersimpan = (new ReservasiModel())->insert([
            'nama'        => trim($input['name']),
            'email'       => $input['email'],
            'no_hp'       => $input['phone'],
            'tanggal'     => $input['date'],
            'jam'         => $input['time'],
            'jumlah_tamu' => $input['people'],
            'catatan'     => trim($input['message'] ?? '') ?: null,
            'status'      => 'Menunggu',
        ]);

        if ($tersimpan === false) {
            return $tujuan->withInput()->with('error', 'Reservasi gagal disimpan. Silakan coba lagi.');
        }

        return $tujuan->with('sukses', 'Terima kasih ' . trim($input['name']) . '. Reservasi Anda tersimpan dan menunggu konfirmasi.');
    }
}

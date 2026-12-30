<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        // Data contoh. Nanti diganti hitungan dan data dari Model.
        $data = [
            // [label, angka, ikon Bootstrap Icons]
            'statistik' => [
                ['Total Menu', 12, 'bi-journal-text'],
                ['Reservasi Hari Ini', 3, 'bi-calendar-event'],
                ['Menunggu Konfirmasi', 2, 'bi-hourglass-split'],
                ['Total Reservasi', 24, 'bi-people'],
            ],
            // [nama, tanggal, jam, jumlah tamu, status]
            'reservasi' => [
                ['Andi Saputra', '30-12-2026', '18.00', 4, 'Menunggu'],
                ['Siti Rahma', '30-12-2026', '19.00', 2, 'Dikonfirmasi'],
                ['Budi Santoso', '30-12-2026', '19.30', 6, 'Menunggu'],
            ],
        ];

        return view('admin/dashboard', $data);
    }
}

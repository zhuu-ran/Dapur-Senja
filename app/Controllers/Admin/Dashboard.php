<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriMenuModel;
use App\Models\MenuModel;
use App\Models\ReservasiModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $reservasi = new ReservasiModel();

        $data = [
            // countAllResults() = SELECT COUNT(*) dari tabel
            // [label, angka, ikon Bootstrap Icons]
            'statistik' => [
                ['Total Kategori', (new KategoriMenuModel())->countAllResults(), 'bi-tags'],
                ['Total Menu', (new MenuModel())->countAllResults(), 'bi-journal-text'],
                ['Total Reservasi', $reservasi->countAllResults(), 'bi-people'],
                ['Reservasi Menunggu', $reservasi->where('status', 'Menunggu')->countAllResults(), 'bi-hourglass-split'],
            ],
            // 5 reservasi yang paling baru masuk
            'terbaru' => $reservasi->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll(5),
            'badge'   => ReservasiModel::STATUS,
        ];

        return view('admin/dashboard', $data);
    }
}

<?php

namespace App\Controllers;

use App\Models\KategoriMenuModel;
use App\Models\MenuModel;

class Home extends BaseController
{
    public function index(): string
    {
        // Ambil semua kategori, lalu siapkan wadah item untuk tiap kategori
        $menu = [];
        foreach ((new KategoriMenuModel())->orderBy('id')->findAll() as $k) {
            $menu[$k['id']] = ['slug' => $k['slug'], 'label' => $k['nama_kategori'], 'items' => []];
        }

        // Cukup 1 query JOIN, lalu menu dikelompokkan sesuai kategorinya
        foreach ((new MenuModel())->getMenuDenganKategori() as $item) {
            $menu[$item['kategori_id']]['items'][] = $item;
        }

        return view('frontend/beranda', ['menu' => $menu]);
    }
}

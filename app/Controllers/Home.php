<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        // Data menu masih statis. Nanti diganti dengan data dari Model (MySQL).
        // Format tiap item: [nama, deskripsi, harga, file gambar]
        $menu = [
            'pembuka' => [
                'label' => 'Pembuka',
                'items' => [
                    ['Lumpia Senja', 'Lumpia goreng renyah isi sayur & ayam dengan saus manis pedas', 25000, 'menu-item-1.png'],
                    ['Tahu Lada Garam', 'Potongan tahu crispy dengan bawang putih goreng & cabai rawit', 22000, 'menu-item-2.png'],
                    ['Salad Mangga Muda', 'Irisan mangga segar, kacang sangrai, & dressing jeruk nipis', 28000, 'menu-item-3.png'],
                ],
            ],
            'utama' => [
                'label' => 'Hidangan Utama',
                'items' => [
                    ['Nasi Bakar Ayam', 'Nasi gurih daun kemangi, ayam suwir pedas, sambal terasi', 42000, 'menu-item-4.png'],
                    ['Iga Bakar Madu', 'Iga sapi empuk dengan olesan madu kecap & nasi hangat', 75000, 'menu-item-5.png'],
                    ['Gurame Asam Manis', 'Ikan gurame goreng kering dengan siraman saus nanas segar', 68000, 'menu-item-6.png'],
                ],
            ],
            'minuman' => [
                'label' => 'Minuman',
                'items' => [
                    ['Es Kopi Senja', 'Espresso house blend, susu segar, & gula aren alami', 24000, 'menu-item-1.png'],
                    ['Wedang Jahe Madu', 'Seduhan jahe merah hangat, serai, & madu murni', 20000, 'menu-item-2.png'],
                    ['Lychee Tea', 'Teh melati dingin dengan buah leci utuh & daun mint', 22000, 'menu-item-3.png'],
                ],
            ],
            'penutup' => [
                'label' => 'Penutup',
                'items' => [
                    ['Pisang Goreng Aren', 'Pisang kepok krispi dengan taburan keju & saus gula aren', 25000, 'menu-item-4.png'],
                    ['Puding Kelapa Muda', 'Puding lembut beraroma pandan dengan daging kelapa muda', 24000, 'menu-item-5.png'],
                    ['Es Campur Senja', 'Kombinasi alpukat, nangka, cincau, & susu kental manis', 28000, 'menu-item-6.png'],
                ],
            ],
        ];

        // view() memanggil app/Views/frontend/beranda.php, array = data yang dikirim ke View
        return view('frontend/beranda', ['menu' => $menu]);
    }
}

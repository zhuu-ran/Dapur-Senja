<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table      = 'menu';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Hanya kolom ini yang boleh diisi lewat insert()/update()
    protected $allowedFields = ['kategori_id', 'nama_menu', 'deskripsi', 'harga', 'foto'];

    // Folder foto unggahan, relatif terhadap public/
    public const FOLDER_UPLOAD = 'uploads/menu/';

    // Cari foto di folder upload, lalu gambar bawaan; jika tidak ada pakai logo
    public static function urlFoto(?string $nama): string
    {
        foreach ([self::FOLDER_UPLOAD, 'assets/img/menu/'] as $folder) {
            if ($nama && is_file(FCPATH . $folder . $nama)) {
                return base_url($folder . $nama);
            }
        }

        return base_url('assets/img/logo.png');
    }

    // Daftar menu beserta nama & slug kategorinya. Isi $slug untuk menyaring satu kategori.
    public function getMenuDenganKategori(?string $slug = null): array
    {
        // JOIN: menu.kategori_id (FK) dicocokkan dengan kategori_menu.id
        $this->select('menu.*, kategori_menu.nama_kategori, kategori_menu.slug')
            ->join('kategori_menu', 'kategori_menu.id = menu.kategori_id')
            ->orderBy('menu.kategori_id')
            ->orderBy('menu.id');

        if ($slug !== null) {
            $this->where('kategori_menu.slug', $slug);
        }

        return $this->findAll();
    }
}

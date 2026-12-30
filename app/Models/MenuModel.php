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

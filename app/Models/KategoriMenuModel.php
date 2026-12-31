<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriMenuModel extends Model
{
    protected $table      = 'kategori_menu';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Hanya kolom ini yang boleh diisi lewat insert()/update()
    protected $allowedFields = ['nama_kategori', 'slug'];

    // Daftar kategori beserta jumlah menunya
    public function getDenganJumlahMenu(): array
    {
        // LEFT JOIN: kategori yang belum punya menu tetap tampil (jumlah 0)
        return $this->select('kategori_menu.*, COUNT(menu.id) AS jumlah_menu')
            ->join('menu', 'menu.kategori_id = kategori_menu.id', 'left')
            ->groupBy('kategori_menu.id')
            ->orderBy('kategori_menu.id')
            ->findAll();
    }
}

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
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservasiModel extends Model
{
    protected $table      = 'reservasi';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Hanya kolom ini yang boleh diisi lewat insert()/update()
    protected $allowedFields = ['nama', 'email', 'no_hp', 'tanggal', 'jam', 'jumlah_tamu', 'catatan', 'status'];
}

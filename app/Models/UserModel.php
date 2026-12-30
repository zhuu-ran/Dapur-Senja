<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Hanya kolom ini yang boleh diisi lewat insert()/update()
    protected $allowedFields = ['nama', 'email', 'password', 'role'];

    // SELECT * FROM users WHERE email = ? LIMIT 1
    public function cariByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }
}

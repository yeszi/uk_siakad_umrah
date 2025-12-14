<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user'; // Nama tabel di database
    protected $primaryKey = 'id_user'; // Primary key tabel
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // --- TAMBAHAN DI SINI ---
    // Daftarkan kolom yang boleh diisi/di-update
    protected $allowedFields    = [
        'nama_user', 
        'password_hash', 
        'role', 
        'kode_peran'
    ];
    // --- BATAS TAMBAHAN ---


    /**
     * Mengambil data user berdasarkan username
     */
    public function getUserByUsername($username)
    {
        // SELECT * FROM user WHERE nama_user = $username
        return $this->where('nama_user', $username)->first();
    }
}

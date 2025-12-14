<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'nim';
    protected $useAutoIncrement = false; // NIM bukan auto-increment
    protected $returnType       = 'array'; // Mengembalikan data sebagai array
    protected $useSoftDeletes   = false; // Kita tidak pakai soft delete

    // Kolom yang diizinkan untuk diisi (PENTING!)
    protected $allowedFields    = ['nim', 'nama'];

    // (Kita bisa tambahkan fungsi custom di sini nanti jika perlu)
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class RuanganModel extends Model
{
    protected $table            = 'ruangan';
    protected $primaryKey       = 'id_ruangan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    
    // --- INI PERBAIKANNYA ---
    // Tambahkan 'nama_ruangan' agar bisa disimpan
    protected $allowedFields    = ['nama_ruangan'];
    // --- BATAS PERBAIKAN ---

    // (Anda bisa tambahkan timestamp jika perlu, tapi untuk sekarang tidak)
    protected $useTimestamps = false; 
}

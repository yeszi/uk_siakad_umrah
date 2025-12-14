<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal';
    protected $primaryKey       = 'id_jadwal';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Kolom yang diizinkan untuk diisi
    protected $allowedFields    = [
        'nama_kelas', 
        'id_mata_kuliah', 
        'id_ruangan', 
        'nidn', 
        'hari', 
        'jam'
    ];

    /**
     * Fungsi custom untuk mengambil semua data jadwal
     * LENGKAP dengan nama dosen, matkul, dan ruangan
     * (Ini adalah 'R' - Read kita)
     */
    public function getAllJadwalWithDetails()
    {
        // Kita gunakan Query Builder untuk JOIN
        return $this->select('jadwal.*, 
                              mata_kuliah.nama_mata_kuliah, 
                              mata_kuliah.sks, 
                              dosen.nama AS nama_dosen, 
                              ruangan.nama_ruangan')
                    ->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah')
                    ->join('dosen', 'dosen.nidn = jadwal.nidn')
                    ->join('ruangan', 'ruangan.id_ruangan = jadwal.id_ruangan')
                    ->findAll(); // Ambil semua hasilnya
    }

    /**
     * Fungsi custom untuk mengambil semua data jadwal
     * SPESIFIK untuk satu NIDN dosen
     *
     * @param string $nidn NIDN Dosen
     */
    public function getJadwalByNidn($nidn)
    {
        // Kita gunakan Query Builder untuk JOIN dan WHERE
        return $this->select('jadwal.*, 
                               mata_kuliah.nama_mata_kuliah, 
                               mata_kuliah.sks, 
                               dosen.nama AS nama_dosen, 
                               ruangan.nama_ruangan')
                    ->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah')
                    ->join('dosen', 'dosen.nidn = jadwal.nidn')
                    ->join('ruangan', 'ruangan.id_ruangan = jadwal.id_ruangan')
                    ->where('jadwal.nidn', $nidn) // <-- FILTER KUNCINYA DI SINI
                    ->findAll(); // Ambil semua hasilnya
    }

} // <-- PENUTUP CLASS YANG BENAR ADA DI SINI
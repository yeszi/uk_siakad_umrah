<?php

namespace App\Models;

use CodeIgniter\Model;

class RencanaStudiModel extends Model
{
    protected $table            = 'rencana_studi';
    protected $primaryKey       = 'id_rencana_studi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Kolom yang diizinkan untuk diisi
    protected $allowedFields    = ['nim', 'id_jadwal', 'nilai_angka', 'nilai_huruf'];


    /**
     * Fungsi custom untuk mengambil ID Jadwal apa saja
     * yang sudah diambil oleh seorang mahasiswa.
     *
     * @param string $nim NIM mahasiswa
     * @return array Array berisi [id_jadwal, id_jadwal, ...]
     */
    public function getTakenJadwalIds($nim)
    {
        // 1. Ambil semua data krs untuk nim ini
        // SELECT * FROM rencana_studi WHERE nim = $nim
        $data = $this->where('nim', $nim)->findAll();

        if (empty($data)) {
            return []; // Kembalikan array kosong jika belum ambil apa-apa
        }

        // 2. "Memipihkan" array, kita hanya butuh kolom 'id_jadwal'
        // dari [ [...'id_jadwal'=>1], [...'id_jadwal'=>3] ]
        // menjadi [ 1, 3 ]
        $ids = array_column($data, 'id_jadwal');

        return $ids;
    }

    /**
     * Fungsi custom untuk mengambil daftar mahasiswa
     * yang terdaftar di satu jadwal spesifik.
     *
     * @param int $id_jadwal ID Jadwal
     */
    public function getStudentsByJadwal($id_jadwal)
    {
        // Kita gunakan Query Builder untuk JOIN
        // Kita butuh semua data dari 'rencana_studi' (termasuk nilai)
        // dan nama mahasiswa dari tabel 'mahasiswa'
        return $this->select('rencana_studi.*, mahasiswa.nama')
                    ->join('mahasiswa', 'mahasiswa.nim = rencana_studi.nim')
                    ->where('rencana_studi.id_jadwal', $id_jadwal)
                    ->findAll();
    }

    /**
     * Fungsi custom untuk mengambil data KHS (Kartu Hasil Studi)
     * lengkap untuk seorang mahasiswa.
     *
     * @param string $nim NIM Mahasiswa
     */
    public function getKHSByNim($nim)
    {
        // Query Builder untuk JOIN 4 tabel
        return $this->select('
                        rencana_studi.nilai_angka, 
                        rencana_studi.nilai_huruf, 
                        mata_kuliah.kode_mata_kuliah, 
                        mata_kuliah.nama_mata_kuliah, 
                        mata_kuliah.sks,
                        nilai_mutu.nilai_mutu
                    ')
                    ->join('jadwal', 'jadwal.id_jadwal = rencana_studi.id_jadwal')
                    ->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah')
                    
                    // PENTING: LEFT JOIN
                    // Agar matkul yang nilainya NULL (belum dinilai) tetap tampil
                    ->join('nilai_mutu', 'nilai_mutu.nilai_huruf = rencana_studi.nilai_huruf', 'left') 
                    
                    ->where('rencana_studi.nim', $nim)
                    ->findAll();
    }
    
}


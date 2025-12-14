<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiMutuModel extends Model
{
    protected $table            = 'nilai_mutu';
    protected $primaryKey       = 'nilai_huruf';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    
    // Kolom yang diizinkan (meskipun kita tidak akan CUD, ini praktik baik)
    protected $allowedFields    = ['nilai_huruf', 'nilai_mutu'];

    /**
     * Mencari nilai huruf berdasarkan nilai angka yang dimasukkan Dosen.
     * Aturan konversi (Asumsi dari skala nilai yang Anda berikan):
     * A = 4.00 ( >= 3.50)
     * A- = 3.50 ( >= 3.00)
     * B = 3.00 ( >= 2.50)
     * B- = 2.50 ( >= 2.00)
     * C = 2.00 ( >= 1.50)
     * C- = 1.50 ( >= 1.00)
     * D = 1.00 ( >= 0.00, karena nilai angka >= 0 dan belum E)
     * E = 0.00 (Nilai Angka < 0, atau kita bisa tetapkan batas minimum)
     * * Karena kita menyimpan di database, kita akan membuat logika yang solid.
     * Kita asumsikan Nilai Huruf dihitung berdasarkan Nilai Mutu, dan batasnya adalah:
     * A >= 85
     * A- >= 80
     * B+ >= 75
     * B >= 70
     * B- >= 65
     * C+ >= 60
     * C >= 55
     * C- >= 50
     * D >= 45
     * E < 45
     * * KARENA ANDA MEMBERI SKALA A, A-, B, B-, C, C-, D, E, kita pakai batas sederhana:
     * A >= 80
     * A- >= 75
     * B >= 70
     * B- >= 65
     * C >= 60
     * C- >= 55
     * D >= 50
     * E < 50
     * * (Kita bisa menggunakan skala yang lebih spesifik jika Anda berikan)
     */
    public function convertAngkaToHuruf(int $nilai_angka): string
    {
        if ($nilai_angka >= 85) {
            return 'A';
        }
        if ($nilai_angka >= 75) {
            return 'A-';
        }
        if ($nilai_angka >= 70) {
            return 'B';
        }
        if ($nilai_angka >= 69) {
            return 'B-';
        }
        if ($nilai_angka >= 60) {
            return 'C';
        }
        if ($nilai_angka >= 55) {
            return 'C-';
        }
        if ($nilai_angka >= 50) {
            return 'D';
        }
        return 'E';
    }
}
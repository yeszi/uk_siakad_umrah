<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\RencanaStudiModel; // Model untuk ambil data KHS

class KhsController extends BaseController
{
    /**
     * Menampilkan halaman KHS (Kartu Hasil Studi)
     */
    public function index()
    {
        // 1. Inisialisasi model dan session
        $krs_model = new RencanaStudiModel();
        $session = session();

        // 2. Ambil NIM mahasiswa dari session
        $nim = $session->get('kode_peran'); // 'kode_peran' berisi NIM

        // 3. Ambil data KHS dari model (yang sudah di-JOIN 4 tabel)
        $khs_data = $krs_model->getKHSByNim($nim);

        // --- 4. LOGIKA PERHITUNGAN IPK ---
        // Sesuai rumus: IPK = Total (SKS * Nilai Mutu) / Total SKS
        
        $total_sks = 0;
        $total_mutu_x_sks = 0; // Ini adalah 'total_nilai_mutu' di rumus

        foreach ($khs_data as $matkul) {
            // Kita hanya hitung matkul yang SUDAH punya nilai
            if ($matkul['nilai_mutu'] !== null) {
                // Tambahkan SKS matkul ini ke total SKS
                $total_sks += (int)$matkul['sks'];
                
                // Tambahkan (SKS * Nilai Mutu) matkul ini ke total mutu
                $total_mutu_x_sks += ((int)$matkul['sks'] * (float)$matkul['nilai_mutu']);
            }
        }

        // Hitung IPK, hindari pembagian dengan nol
        if ($total_sks > 0) {
            $ipk = $total_mutu_x_sks / $total_sks;
        } else {
            $ipk = 0; // Belum ada matkul yang dinilai
        }
        // --- SELESAI LOGIKA IPK ---


        // 5. Siapkan data untuk dikirim ke view
        $data = [
            'khs'      => $khs_data,           // Data tabel KHS
            'total_sks' => $total_sks,          // Total SKS yang sudah dinilai
            'total_mutu_x_sks' => $total_mutu_x_sks,  // Total SKS x Mutu
            'ipk'      => number_format($ipk, 2), // IPK dibulatkan 2 desimal
        ];

        // 6. Tampilkan view
        return view('mahasiswa/khs/index_view', $data);
    }
}
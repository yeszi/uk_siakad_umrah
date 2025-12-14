<?php

namespace App\Controllers\Dosen; // <-- BENAR

use App\Controllers\BaseController; // <-- BENAR
use App\Models\JadwalModel; // <-- BENAR

class JadwalController extends BaseController
{
    /**
     * Menampilkan halaman daftar jadwal mengajar (Read)
     */
    public function index()
    {
        // 1. Inisialisasi model dan session
        $model = new JadwalModel();
        $session = session();

        // 2. Ambil NIDN Dosen dari session
        // Ingat, kita simpan NIDN di 'kode_peran' saat login
        $nidn_dosen = $session->get('kode_peran');

        // 3. Siapkan data
        $data = [
            // 4. Panggil fungsi 'getJadwalByNidn'
            'jadwal_mengajar' => $model->getJadwalByNidn($nidn_dosen),
        ];

        // 5. Kirim data ke view (yang akan kita buat)
        return view('dosen/jadwal/index_view', $data);
    }

    // (Nanti kita akan tambahkan fungsi 'isi nilai' di sini)
}
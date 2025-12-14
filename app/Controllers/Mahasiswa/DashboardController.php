<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use App\Models\RencanaStudiModel; // Untuk hitung SKS
use App\Models\JadwalModel;       // Untuk ambil data jadwal

class DashboardController extends BaseController
{
    public function index()
    {
        $session = session();
        $nim = $session->get('kode_peran'); // Ambil NIM dari session

        // Inisialisasi model
        $mahasiswa_model = new MahasiswaModel();
        $krs_model = new RencanaStudiModel();
        $jadwal_model = new JadwalModel(); // Model untuk jadwal
        
        // 1. Ambil data mahasiswa (untuk nama)
        $data_mahasiswa = $mahasiswa_model->find($nim);
        
        // 2. Ambil data KHS (untuk hitung SKS)
        $khs_data = $krs_model->getKHSByNim($nim);

        // 3. Hitung total SKS yang diambil
        $total_sks_diambil = 0;
        foreach ($khs_data as $matkul) {
            $total_sks_diambil += (int)$matkul['sks'];
        }

        // 4. Ambil data jadwal (untuk view lama Anda, meski tidak dipakai di view baru)
        $data_jadwal = $jadwal_model->getAllJadwalWithDetails();
        
        // 5. Ambil ID jadwal yang sudah diambil
        $jadwal_sudah_diambil = $krs_model->getTakenJadwalIds($nim);


        // 6. Siapkan data untuk dikirim ke view
        $data = [
            'mahasiswa'         => $data_mahasiswa,
            'total_sks_diambil' => $total_sks_diambil,
            'semua_jadwal'      => $data_jadwal, // Mengirimkan variabel yg error
            'jadwal_diambil_ids' => $jadwal_sudah_diambil // Mengirimkan variabel yg error
        ];
        
        // Kirim data ke view
        return view('mahasiswa/dashboard_view', $data);
    }
}


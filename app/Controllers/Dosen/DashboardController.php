<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;       // Panggil DosenModel
use App\Models\JadwalModel;      // Panggil JadwalModel

// --- PERBAIKAN: Nama Class diubah menjadi DashboardController ---
class DashboardController extends BaseController
{
    public function index()
    {
        $session = session();
        $nidn = $session->get('kode_peran'); // Ambil NIDN dari session

        // Inisialisasi model
        $dosen_model = new DosenModel();
        $jadwal_model = new JadwalModel();
        
        // Ambil data dosen (untuk nama)
        $data_dosen = $dosen_model->find($nidn);
        
        // Ambil jumlah jadwal yang diampu
        $jumlah_jadwal = $jadwal_model->where('nidn', $nidn)->countAllResults();

        // Kita siapkan data untuk ditampilkan di view
        $data = [
            'dosen'         => $data_dosen,
            'jumlah_jadwal' => $jumlah_jadwal
        ];
        
        // Kirim data ke view
        return view('dosen/dashboard_view', $data);
    }
}


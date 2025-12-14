<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\JadwalModel; // Model untuk ambil daftar jadwal
use App\Models\RencanaStudiModel; // Model untuk cek KRS

class KrsController extends BaseController
{
// ... (setelah baris 'class KrsController ...')

    /**
     * Menampilkan halaman KRS (Read)
     */
    public function index()
    {
        // 1. Inisialisasi model
        $jadwal_model = new JadwalModel();
        $krs_model = new RencanaStudiModel();
        $session = session();

        // 2. Ambil NIM mahasiswa dari session
        $nim_mahasiswa = $session->get('kode_peran'); // 'kode_peran' berisi NIM

        // 3. Ambil data
        
        //    a) Ambil daftar semua jadwal yang ada (sudah di-JOIN)
        $data_jadwal = $jadwal_model->getAllJadwalWithDetails();
        
        //    b) Ambil array berisi ID jadwal yang SUDAH diambil mhs ini
        //       (Hasilnya: [1, 5, 7])
        $jadwal_sudah_diambil = $krs_model->getTakenJadwalIds($nim_mahasiswa);

        // 4. Siapkan data untuk dikirim ke view
        $data = [
            'semua_jadwal'      => $data_jadwal,
            'jadwal_diambil_ids' => $jadwal_sudah_diambil,
        ];

        // 5. Tampilkan view
        return view('mahasiswa/krs/index_view', $data);
    }

    /**
     * Memproses "Ambil" Matkul (Create)
     * @param int $id_jadwal ID Jadwal dari URL
     */
    public function ambil($id_jadwal)
    {
        $session = session();
        $model = new RencanaStudiModel(); // Panggil model

        // 1. Siapkan data yang akan disimpan
        $data = [
            'nim'       => $session->get('kode_peran'), // Ambil NIM dari session
            'id_jadwal' => $id_jadwal                    // Ambil ID dari URL
        ];

        // 2. Coba simpan data ke database
        try {
            $model->save($data); // Ini akan 'INSERT' data baru
            
            // 3. Jika berhasil, set pesan sukses
            $session->setFlashdata('success', 'Mata kuliah berhasil diambil.');

        } catch (\Exception $e) {
            // 4. Jika gagal (misal: duplikat, dll), set pesan error
            // (Meskipun view kita sudah mencegah duplikat, ini pengaman)
            log_message('error', 'Gagal ambil KRS: ' . $e->getMessage());
            $session->setFlashdata('error', 'Terjadi kesalahan. Gagal mengambil mata kuliah.');
        }

        // 5. Kembalikan pengguna ke halaman KRS
        return redirect()->to('/mahasiswa/krs');
    }

// ... (tutup class) ...
}
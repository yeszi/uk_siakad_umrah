<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\RencanaStudiModel; // Model untuk KRS
use App\Models\JadwalModel;       // Model untuk info jadwal
use App\Models\NilaiMutuModel;    // PENTING: Untuk konversi nilai

class NilaiController extends BaseController
{
    /**
     * Menampilkan halaman daftar mahasiswa & form isi nilai
     * @param int $id_jadwal ID Jadwal dari URL
     */
    public function index($id_jadwal)
    {
        // 1. Inisialisasi model
        $krs_model = new RencanaStudiModel();
        $jadwal_model = new JadwalModel();
        
        // 2. Ambil data
        $daftar_mahasiswa = $krs_model->getStudentsByJadwal($id_jadwal);
        
        // Ambil info detail jadwal (untuk judul halaman)
        $semua_jadwal = $jadwal_model->getAllJadwalWithDetails();
        $info_jadwal = null;
        foreach ($semua_jadwal as $jadwal) {
            if ($jadwal['id_jadwal'] == $id_jadwal) {
                $info_jadwal = $jadwal;
                break;
            }
        }

        // 3. Siapkan data untuk dikirim ke view
        $data = [
            'mahasiswa_di_kelas' => $daftar_mahasiswa,
            'info_jadwal'        => $info_jadwal,
        ];

        // 4. Kirim data ke view
        return view('dosen/nilai/index_view', $data);
    }
    
    /**
     * Memproses penyimpanan nilai mahasiswa (Update)
     */
    public function save()
    {
        $session = session();
        $krs_model = new RencanaStudiModel();
        $mutu_model = new NilaiMutuModel(); // Panggil model konversi

        // 1. Ambil data dari form
        $all_nilai = $this->request->getPost('nilai');
        $id_jadwal = $this->request->getPost('id_jadwal');

        // 2. Cek validasi untuk setiap nilai angka (opsional, tapi bagus)
        $rules = [];
        foreach (array_keys($all_nilai) as $id_krs) {
            // Kita hanya validasi nilai angka
            $rules["nilai.{$id_krs}.nilai_angka"] = 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]';
        }
        
        if (!$this->validate($rules)) {
            // Jika validasi angka gagal (misal: diisi huruf), kembalikan error
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors())
                             ->with('error', 'Input nilai harus angka antara 0-100.');
        }


        if (!empty($all_nilai)) {
            // 3. Loop setiap data nilai yang dikirim
            foreach ($all_nilai as $id_rencana_studi => $nilai) {
                $nilai_angka = (int)$nilai['nilai_angka'];
                
                // HANYA UPDATE jika nilai angka diisi
                if (!empty($nilai_angka)) {
                    
                    // 4. KONVERSI NILAI ANGKA KE HURUF OTOMATIS
                    $nilai_huruf_otomatis = $mutu_model->convertAngkaToHuruf($nilai_angka);
                    
                    $data_update = [
                        'nilai_angka' => $nilai_angka,
                        'nilai_huruf' => $nilai_huruf_otomatis, // Disimpan otomatis
                    ];
                    
                    // 5. Update database
                    $krs_model->update($id_rencana_studi, $data_update);
                }
            }
        }

        // 6. Set pesan sukses dan redirect kembali
        $session->setFlashdata('success', 'Nilai dan konversi huruf berhasil disimpan.');
        return redirect()->to('/dosen/nilai/kelas/' . $id_jadwal);
    }
}
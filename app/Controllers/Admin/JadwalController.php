<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JadwalModel;
use App\Models\MataKuliahModel; // Panggil model untuk dropdown
use App\Models\DosenModel;       // Panggil model untuk dropdown
use App\Models\RuanganModel;     // Panggil model untuk dropdown

class JadwalController extends BaseController
{
    /**
     * Menampilkan halaman daftar jadwal (Read)
     */
    public function index()
    {
        $model = new JadwalModel();
        $data = [
            'jadwal' => $model->getAllJadwalWithDetails(), 
        ];
        return view('admin/jadwal/index_view', $data);
    }

    /**
     * Menampilkan form untuk menambah data jadwal (Create)
     */
    public function create()
    {
        helper('form'); 

        $matkul_model = new MataKuliahModel();
        $dosen_model = new DosenModel();
        $ruangan_model = new RuanganModel();

        $data = [
            'mata_kuliah' => $matkul_model->findAll(), 
            'dosen'       => $dosen_model->findAll(), 
            'ruangan'     => $ruangan_model->findAll(), 
            'validation'  => \Config\Services::validation() 
        ];

        return view('admin/jadwal/create_view', $data);
    }

    /**
     * Menyimpan data jadwal baru
     */
    public function save()
    {
        // (Asumsi Anda sudah punya logika validasi di sini)
        // ...

        $model = new JadwalModel();
        $data = [
            'id_mata_kuliah' => $this->request->getPost('id_mata_kuliah'),
            'nidn'           => $this->request->getPost('nidn'),
            'id_ruangan'     => $this->request->getPost('id_ruangan'),
            'nama_kelas'     => $this->request->getPost('nama_kelas'),
            'hari'           => $this->request->getPost('hari'),
            'jam'            => $this->request->getPost('jam'),
        ];
        
        $model->save($data);

        session()->setFlashdata('success', 'Jadwal baru berhasil ditambahkan.');
        return redirect()->to('/admin/jadwal');
    }

    /**
     * Menampilkan form untuk mengedit data (Update)
     * @param int $id_jadwal
     */
    public function edit($id_jadwal)
    {
        helper('form');
        
        $model = new JadwalModel();
        $matkul_model = new MataKuliahModel();
        $dosen_model = new DosenModel();
        $ruangan_model = new RuanganModel();

        $data = [
            'jadwal'      => $model->find($id_jadwal), // Data jadwal spesifik
            'mata_kuliah' => $matkul_model->findAll(), // Data untuk dropdown
            'dosen'       => $dosen_model->findAll(), // Data untuk dropdown
            'ruangan'     => $ruangan_model->findAll(), // Data untuk dropdown
        ];

        if (empty($data['jadwal'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Jadwal tidak ditemukan.');
        }

        return view('admin/jadwal/edit_view', $data);
    }

    /**
     * Memproses data dari form edit (Update)
     * @param int $id_jadwal
     */
    public function update($id_jadwal)
    {
        // (Asumsi Anda sudah punya logika validasi di sini)
        // ...

        $model = new JadwalModel();
        $data = [
            'id_mata_kuliah' => $this->request->getPost('id_mata_kuliah'),
            'nidn'           => $this->request->getPost('nidn'),
            'id_ruangan'     => $this->request->getPost('id_ruangan'),
            'nama_kelas'     => $this->request->getPost('nama_kelas'),
            'hari'           => $this->request->getPost('hari'),
            'jam'            => $this->request->getPost('jam'),
        ];
        
        $model->update($id_jadwal, $data);

        session()->setFlashdata('success', 'Jadwal berhasil diperbarui.');
        return redirect()->to('/admin/jadwal');
    }

    /**
     * Menghapus data jadwal (Delete)
     * @param int $id_jadwal
     */
    public function delete($id_jadwal)
    {
        $model = new JadwalModel();
        $model->delete($id_jadwal);
        
        session()->setFlashdata('success', 'Jadwal berhasil dihapus.');
        return redirect()->to('/admin/jadwal');
    }

} // <-- INI ADALAH '}' PENUTUP CLASS YANG MUNGKIN HILANG


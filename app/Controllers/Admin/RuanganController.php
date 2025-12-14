<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RuanganModel; // Panggil model

class RuanganController extends BaseController
{
    /**
     * Menampilkan daftar ruangan
     */
    public function index()
    {
        $model = new RuanganModel();
        $data = [
            'ruangan' => $model->findAll(),
        ];
        return view('admin/ruangan/index_view', $data);
    }

    /**
     * Menampilkan form tambah ruangan
     */
    public function create()
    {
        helper('form');
        return view('admin/ruangan/create_view');
    }

    /**
     * Menyimpan data ruangan baru
     */
    public function save()
    {
        // Aturan validasi
        $rules = [
            'nama_ruangan' => [
                'rules' => 'required|min_length[3]|is_unique[ruangan.nama_ruangan]',
                'errors' => [
                    'required' => 'Nama ruangan harus diisi.',
                    'min_length' => 'Nama ruangan minimal 3 karakter.',
                    'is_unique' => 'Nama ruangan ini sudah ada.'
                ]
            ]
        ];

        // Cek validasi
        if (!$this->validate($rules)) {
            // --- PERBAIKAN PENTING ---
            // Kirim error kembali ke form menggunakan flashdata 'errors'
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        // Jika lolos, simpan data
        $model = new RuanganModel();
        $model->save([
            'nama_ruangan' => $this->request->getPost('nama_ruangan')
        ]);

        session()->setFlashdata('success', 'Data ruangan berhasil ditambahkan.');
        return redirect()->to('/admin/ruangan');
    }

    /**
     * Menampilkan form edit ruangan
     */
    public function edit($id)
    {
        helper('form');
        $model = new RuanganModel();
        $data = [
            'ruangan' => $model->find($id)
        ];

        if (!$data['ruangan']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Ruangan tidak ditemukan.');
        }

        return view('admin/ruangan/edit_view', $data);
    }

    /**
     * Mengupdate data ruangan
     */
    public function update($id)
    {
        // Aturan validasi
        $rules = [
            'nama_ruangan' => [
                // Cek unik, tapi abaikan ID saat ini
                'rules' => "required|min_length[3]|is_unique[ruangan.nama_ruangan,id_ruangan,{$id}]",
                'errors' => [
                    'required' => 'Nama ruangan harus diisi.',
                    'min_length' => 'Nama ruangan minimal 3 karakter.',
                    'is_unique' => 'Nama ruangan ini sudah dipakai.'
                ]
            ]
        ];

        // Cek validasi
        if (!$this->validate($rules)) {
            // --- PERBAIKAN PENTING ---
            // Kirim error kembali ke form menggunakan flashdata 'errors'
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        // Jika lolos, update data
        $model = new RuanganModel();
        $model->update($id, [
            'nama_ruangan' => $this->request->getPost('nama_ruangan')
        ]);

        session()->setFlashdata('success', 'Data ruangan berhasil di-update.');
        return redirect()->to('/admin/ruangan');
    }

    /**
     * Menghapus data ruangan
     */
    public function delete($id)
    {
        $model = new RuanganModel();
        
        try {
            $model->delete($id);
            session()->setFlashdata('success', 'Data ruangan berhasil dihapus.');
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            // Tangkap error jika ruangan masih dipakai di tabel 'jadwal'
            session()->setFlashdata('error', 'Data ruangan tidak bisa dihapus karena masih digunakan di tabel Jadwal.');
        }

        return redirect()->to('/admin/ruangan');
    }
}

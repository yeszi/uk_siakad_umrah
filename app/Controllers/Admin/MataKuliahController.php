<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MataKuliahModel; // Panggil model

class MataKuliahController extends BaseController
{
    /**
     * Menampilkan daftar mata kuliah
     */
    public function index()
    {
        $model = new MataKuliahModel();
        $data = [
            'mata_kuliah' => $model->findAll(),
        ];
        return view('admin/matakuliah/index_view', $data);
    }

    /**
     * Menampilkan form tambah mata kuliah
     */
    public function create()
    {
        helper('form');
        return view('admin/matakuliah/create_view');
    }

    /**
     * Menyimpan data mata kuliah baru
     */
    public function save()
    {
        // Aturan validasi
        $rules = [
            'kode_mata_kuliah' => [
                'rules' => 'required|is_unique[mata_kuliah.kode_mata_kuliah]',
                'errors' => [
                    'required' => 'Kode MK harus diisi.',
                    'is_unique' => 'Kode MK ini sudah ada.'
                ]
            ],
            'nama_mata_kuliah' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama MK harus diisi.',
                    'min_length' => 'Nama MK minimal 3 karakter.'
                ]
            ],
            'sks' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'SKS harus diisi.',
                    'numeric' => 'SKS harus berupa angka.',
                    'greater_than' => 'SKS harus lebih dari 0.'
                ]
            ]
        ];

        // Cek validasi
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        // Jika lolos, simpan data
        $model = new MataKuliahModel();
        $model->save([
            'kode_mata_kuliah' => $this->request->getPost('kode_mata_kuliah'),
            'nama_mata_kuliah' => $this->request->getPost('nama_mata_kuliah'),
            'sks' => $this->request->getPost('sks')
        ]);

        session()->setFlashdata('success', 'Data mata kuliah berhasil ditambahkan.');
        return redirect()->to('/admin/matakuliah');
    }

    /**
     * Menampilkan form edit mata kuliah
     */
    public function edit($id)
    {
        helper('form');
        $model = new MataKuliahModel();
        $data = [
            'matakuliah' => $model->find($id) // Ganti nama variabel
        ];

        if (!$data['matakuliah']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Mata Kuliah tidak ditemukan.');
        }

        return view('admin/matakuliah/edit_view', $data);
    }

    /**
     * Mengupdate data mata kuliah
     */
    public function update($id)
    {
        // Aturan validasi
        $rules = [
            'kode_mata_kuliah' => [
                'rules' => "required|is_unique[mata_kuliah.kode_mata_kuliah,id_mata_kuliah,{$id}]",
                'errors' => [
                    'required' => 'Kode MK harus diisi.',
                    'is_unique' => 'Kode MK ini sudah dipakai.'
                ]
            ],
            'nama_mata_kuliah' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama MK harus diisi.',
                    'min_length' => 'Nama MK minimal 3 karakter.'
                ]
            ],
            'sks' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'SKS harus diisi.',
                    'numeric' => 'SKS harus berupa angka.',
                    'greater_than' => 'SKS harus lebih dari 0.'
                ]
            ]
        ];

        // Cek validasi
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        // Jika lolos, update data
        $model = new MataKuliahModel();
        $model->update($id, [
            'kode_mata_kuliah' => $this->request->getPost('kode_mata_kuliah'),
            'nama_mata_kuliah' => $this->request->getPost('nama_mata_kuliah'),
            'sks' => $this->request->getPost('sks')
        ]);

        session()->setFlashdata('success', 'Data mata kuliah berhasil di-update.');
        return redirect()->to('/admin/matakuliah');
    }

    /**
     * Menghapus data mata kuliah
     */
    public function delete($id)
    {
        $model = new MataKuliahModel();
        
        try {
            $model->delete($id);
            session()->setFlashdata('success', 'Data mata kuliah berhasil dihapus.');
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            // Tangkap error jika matakuliah masih dipakai di tabel 'jadwal'
            session()->setFlashdata('error', 'Data mata kuliah tidak bisa dihapus karena masih digunakan di tabel Jadwal.');
        }

        return redirect()->to('/admin/matakuliah');
    }
}

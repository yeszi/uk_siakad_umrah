<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel; // 1. Panggil Model yang sudah kita buat

class MahasiswaController extends BaseController
{
    /**
     * Menampilkan halaman daftar mahasiswa (Read)
     */
    public function index()
    {
        // 2. Buat instance dari model
        $model = new MahasiswaModel();

        // 3. Siapkan data
        $data = [
            'mahasiswa' => $model->findAll(), // 4. Ambil semua data dari model
        ];

        // 5. Kirim data ke view
        return view('admin/mahasiswa/index_view', $data);
    }
    /**
     * Menyimpan data mahasiswa baru (Create - save)
     */
    public function save()
    {
        $model = new MahasiswaModel();

        // Ambil semua input POST
        $data = $this->request->getPost();

        // TODO: tambahkan validasi sebelum simpan
        $model->insert($data);

        // Setelah simpan, redirect ke daftar
        return redirect()->to('/admin/mahasiswa');
    }
    
    /**
     * Menampilkan form untuk menambah data (Create)
     */
    public function create()
    {
        // helper('form') diperlukan untuk validation_list_errors()
        helper('form'); 
        return view('admin/mahasiswa/create_view');
    }

    // (Nanti kita akan tambahkan  update, delete di sini)

    /**
     * Menampilkan form untuk mengedit data (Update)
     * @param string $nim NIM dari URL
     */
    public function edit($nim)
    {
        helper('form'); // Untuk form dan validasi
        $model = new MahasiswaModel();

        // Ambil data mahasiswa berdasarkan NIM
        $data['mahasiswa'] = $model->find($nim);

        if (!$data['mahasiswa']) {
            // Jika data tidak ditemukan, tampilkan error
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Mahasiswa dengan NIM ' . $nim . ' tidak ditemukan.');
        }

        // Tampilkan view form edit dan kirim datanya
        return view('admin/mahasiswa/edit_view', $data);
    }

    /**
     * Menyimpan perubahan data mahasiswa (Update)
     * @param string $nim
     */
    public function update($nim)
    {
        // 1. Aturan Validasi
        // Nama wajib diisi
        $rules = [
            'nama' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama mahasiswa harus diisi.',
                    'min_length' => 'Nama mahasiswa minimal 3 karakter.'
                ]
            ]
        ];

        // 2. Cek Validasi
        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembalikan ke form edit
            // 'withInput()' akan membawa data lama + error
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // 3. Jika Validasi Lolos, siapkan data
        $model = new MahasiswaModel();
        $data = [
            'nama' => $this->request->getPost('nama'),
            // 'nim' tidak perlu di-update karena dia Primary Key
        ];

        // 4. Update data di database
        $model->update($nim, $data);

        // 5. Set Flash Message dan Redirect
        session()->setFlashdata('success', 'Data mahasiswa berhasil di-update.');
        return redirect()->to('/admin/mahasiswa');
    }

    /**
     * Menghapus data mahasiswa (Delete)
     * @param string $nim NIM dari URL
     */
    public function delete($nim)
    {
        $model = new MahasiswaModel();

        // 1. Hapus data dari database berdasarkan NIM
        $model->delete($nim);

        // 2. Set Flash Message dan Redirect
        session()->setFlashdata('success', 'Data mahasiswa berhasil dihapus.');
        return redirect()->to('/admin/mahasiswa');
    }
}
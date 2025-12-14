<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    /**
     * Menampilkan daftar user
     */
    public function index()
    {
        $model = new UserModel();
        $data = [
            'users' => $model->findAll(),
        ];
        return view('admin/user/index_view', $data);
    }

    /**
     * Menampilkan form tambah user
     */
    public function create()
    {
        helper('form');
        return view('admin/user/create_view');
    }

    /**
     * Menyimpan user baru
     */
    public function save()
    {
        helper('form');
        $model = new UserModel();

        // 1. Aturan Validasi
        $rules = [
            'nama_user' => 'required|is_unique[user.nama_user]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required|in_list[admin,dosen,mahasiswa]',
            'kode_peran' => 'permit_empty', // Boleh kosong, misal untuk admin
        ];

        if (!$this->validate($rules)) {
            return view('admin/user/create_view', [
                'validation' => $this->validator,
            ]);
        }

        // 2. Siapkan data (termasuk HASHING PASSWORD)
        $data = [
            'nama_user'  => $this->request->getPost('nama_user'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => $this->request->getPost('role'),
            'kode_peran' => $this->request->getPost('kode_peran'),
        ];

        // 3. Simpan data
        $model->save($data);

        session()->setFlashdata('success', 'User baru berhasil ditambahkan.');
        return redirect()->to('/admin/user');
    }

    /**
     * Menampilkan form edit user
     */
    public function edit($id)
    {
        helper('form');
        $model = new UserModel();
        $data = [
            'user' => $model->find($id),
        ];

        if (!$data['user']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User tidak ditemukan.');
        }

        return view('admin/user/edit_view', $data);
    }

    /**
     * Meng-update data user (termasuk ganti password)
     */
    public function update($id)
    {
        $model = new UserModel();

        // 1. Aturan Validasi
        // 'nama_user' dibuat unik, tapi abaikan ID user saat ini
        $rules = [
            'nama_user' => "required|is_unique[user.nama_user,id_user,{$id}]",
            'role'      => 'required|in_list[admin,dosen,mahasiswa]',
            'kode_peran' => 'permit_empty',
            'password'  => 'permit_empty|min_length[6]', // Password boleh kosong
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // 2. Siapkan data dasar
        $data = [
            'nama_user'  => $this->request->getPost('nama_user'),
            'role'       => $this->request->getPost('role'),
            'kode_peran' => $this->request->getPost('kode_peran'),
        ];

        // 3. LOGIKA GANTI PASSWORD
        // Hanya update password JIKA diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // 4. Update data
        $model->update($id, $data);

        session()->setFlashdata('success', 'Data user berhasil di-update.');
        return redirect()->to('/admin/user');
    }

    /**
     * Menghapus user
     */
    public function delete($id)
    {
        $model = new UserModel();
        $model->delete($id);

        session()->setFlashdata('success', 'User berhasil dihapus.');
        return redirect()->to('/admin/user');
    }
}

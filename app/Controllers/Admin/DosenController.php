<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;

class DosenController extends BaseController
{
    public function index()
    {
        $model = new DosenModel();
        $data = [
            'dosen' => $model->findAll(),
        ];

        return view('admin/dosen/index_view', $data);
    }

    public function create()
    {
        helper('form');
        return view('admin/dosen/create_view');
    }

    public function save()
    {
        $model = new DosenModel();
        // validation: nidn and nama required
        $rules = [
            'nidn' => 'required',
            'nama' => 'required|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'nidn' => $this->request->getPost('nidn'),
            'nama' => $this->request->getPost('nama'),
        ];

        $model->insert($data);

        session()->setFlashdata('success', 'Data dosen berhasil ditambahkan.');
        return redirect()->to('/admin/dosen');
    }

    public function edit($nidn)
    {
        helper('form');
        $model = new DosenModel();
        $data['dosen'] = $model->find($nidn);

        if (!$data['dosen']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Dosen dengan NIDN ' . $nidn . ' tidak ditemukan.');
        }

        return view('admin/dosen/edit_view', $data);
    }

    public function update($nidn)
    {
        // validation: nama required
        $rules = [
            'nama' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama dosen harus diisi.',
                    'min_length' => 'Nama dosen minimal 3 karakter.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $model = new DosenModel();
        $data = [
            'nama' => $this->request->getPost('nama'),
        ];

        $model->update($nidn, $data);

        session()->setFlashdata('success', 'Data dosen berhasil di-update.');
        return redirect()->to('/admin/dosen');
    }

    public function delete($nidn)
    {
        $model = new DosenModel();
        $model->delete($nidn);

        session()->setFlashdata('success', 'Data dosen berhasil dihapus.');
        return redirect()->to('/admin/dosen');
    }
}

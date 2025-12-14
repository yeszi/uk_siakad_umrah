<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // 1. Koneksi Database
        $db = \Config\Database::connect();

        // 2. Ambil data jumlah dari database
        // Nama tabel 'mahasiswa', 'dosen', 'ruangan', 'jadwal' sudah sesuai dengan gambar database kamu
        $data = [
            'total_mahasiswa' => $db->table('mahasiswa')->countAllResults(),
            'total_dosen'     => $db->table('dosen')->countAllResults(),
            'total_ruangan'   => $db->table('ruangan')->countAllResults(),
            'total_jadwal'    => $db->table('jadwal')->countAllResults(),
            'active_link'     => 'dashboard'
        ];

        // 3. Panggil file View (Tampilan)
        return view('admin/dashboard_view', $data);
    }
}
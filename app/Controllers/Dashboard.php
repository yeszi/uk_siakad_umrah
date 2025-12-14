<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    /**
     * Ini adalah controller "Pengarah" atau "Router"
     * Tugasnya hanya me-redirect user berdasarkan role
     */
    public function index()
    {
        $session = session();
        $role = $session->get('role');

        // Cek role dan redirect ke dashboard yang sesuai
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
                break;
            case 'mahasiswa':
                return redirect()->to('/mahasiswa/dashboard'); // <-- Arahkan ke sini
                break;
            case 'dosen':
                return redirect()->to('/dosen/dashboard');
                break;
            default:
                // Jika role tidak jelas, tendang kembali ke login
                return redirect()->to('/logout');
                break;
        }
    }
}

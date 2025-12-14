<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class MahasiswaFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Cek apakah sudah login
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Anda harus login terlebih dahulu!');
        }

        // 2. Cek apakah role-nya BUKAN mahasiswa
        if ($session->get('role') !== 'mahasiswa') {
            // Jika bukan mahasiswa, tendang dia kembali ke dashboard-nya sendiri
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman Mahasiswa.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
<?php

namespace App\Controllers;

// PENTING: Ubah extends dari Controller ke BaseController
// agar session dan helper bisa otomatis ter-load
use App\Controllers\BaseController; 
use App\Models\UserModel; // Import UserModel kita

class Login extends BaseController
{
    /**
     * Menampilkan halaman/form login
     */
    public function index()
    {
        // helper('form') akan kita gunakan nanti saat ada error
        return view('login');
    }

    /**
     * Memproses data login saat form disubmit
     */
    public function attemptLogin()
    {
        $session = session(); // Ambil service session
        $model = new UserModel(); // Buat instance UserModel

        // 1. Ambil data dari form (method POST)
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // 2. Cari user di database lewat Model
        $user = $model->getUserByUsername($username);

        // 3. Cek User dan Verifikasi Password
        if ($user && password_verify($password, $user['password_hash'])) {
            // Jika user ada DAN password benar...
            
            // 4. Buat data session untuk "mengingat" user
            $sessionData = [
                'id_user'   => $user['id_user'],
                'nama_user' => $user['nama_user'],
                'role'      => $user['role'],
                'kode_peran' => $user['kode_peran'], // Isinya NIM/NIDN
                'isLoggedIn' => TRUE
            ];
            $session->set($sessionData);

            // 5. Arahkan ke dashboard
            return redirect()->to('/dashboard');
            
        } else {
            // Jika user tidak ada ATAU password salah...
            
            // 6. Buat flash message untuk error
            $session->setFlashdata('error', 'Username atau Password salah!');
            
            // 7. Kembalikan ke halaman login
            return redirect()->to('/login');
        }
    }

    /**
     * Menghancurkan session (logout)
     */
    public function logout()
    {
        $session = session();
        $session->destroy(); // Hapus semua data session
        
        // Arahkan kembali ke login dengan pesan (opsional)
        return redirect()->to('/login')->with('error', 'Anda telah berhasil logout.');
    }
}
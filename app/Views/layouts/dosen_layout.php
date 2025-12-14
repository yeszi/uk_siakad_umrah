<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title', 'SIAKAD FTTK') ?></title>
    
    <style>
        /* CSS BARU:
          Menggunakan struktur layout Mahasiswa (display: flex)
          + digabung dengan CSS Dosen (tabel, tombol, form)
        */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            background-color: #f8f9fa;
        }
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: 250px;
            background-color: #2c3e50; /* Warna Dosen (lebih gelap) */
            color: white;
            padding: 1.5rem;
            flex-shrink: 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar-header {
            font-size: 1.5rem; /* Ukuran dari layout Dosen */
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #ecf0f1;
            text-align: center;
            /* --- TAMBAHAN: Transisi agar mulus --- */
            transition: color 0.2s;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li {
            margin-bottom: 10px; /* Jarak dari layout Dosen */
        }
        .sidebar-menu li a {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            padding: 12px 15px; /* Ukuran dari layout Dosen */
            border-radius: 6px;
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar-menu li a:hover {
            background-color: #34495e;
            color: white;
        }
        .sidebar-menu li a.active {
            /* --- PERBAIKAN: Diubah jadi biru (spt Mahasiswa) --- */
            background-color: #007bff; 
            color: white;
            font-weight: 500;
        }

        /* --- Konten Utama --- */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            background-color: #f4f7f6; /* Warna BG dari layout Dosen */
        }
        
        /* Header Halaman (Judul & Logout) */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            background-color: white;
            border-bottom: 2px solid #e0e0e0; /* Border dari layout Dosen */
        }
        .header-title {
            font-size: 1.8rem; /* Ukuran dari layout Dosen */
            font-weight: 600;
            margin: 0;
            color: #34495e;
        }
        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 10px 15px; /* Ukuran dari layout Dosen */
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
        }
        
        /* Konten Halaman */
        .content-body {
            padding: 2rem;
            flex-grow: 1;
        }
        .page-content {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        /* --- CSS Tambahan (Gabungan Dosen & Mahasiswa) --- */
        
        /* Box Info (dari layout Dosen) */
        .info-box {
            background: #ecf0f1;
            border: 1px solid #bdc3c7;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-box.welcome-box {
            background: #e6f7ff;
            border-color: #b3e0ff;
            color: #0056b3;
        }
        .info-box h3 { margin-top: 0; }
        .info-kelas { background: #e2e3e5; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        
        /* Tombol (dari layout Dosen) */
        .btn {
            display: inline-block;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }
        .btn-info { background-color: #3498db; }
        .btn-info:hover { background-color: #2980b9; }
        .btn-back { background: #6c757d; margin-bottom: 15px; }
        .btn-back:hover { background: #5a6268; }
        .btn-submit { background: #28a745; border: none; font-size: 1rem; cursor: pointer; margin-top: 1rem; }
        .btn-submit:hover { background: #218838; }

        /* Tabel (dari layout Dosen) */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 1rem; 
            background-color: white;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 0.75rem; 
            text-align: left; 
            vertical-align: middle;
        }
        th { background-color: #f4f4f4; }
        
        td input[type="text"] { 
            width: 90%; 
            padding: 0.5rem; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            font-size: 0.95rem;
        }

        /* Pesan Sukses/Error */
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 0.75rem;
            border-radius: 4px;
            margin-top: 1rem;
            margin-bottom: 1rem;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 0.75rem;
            border-radius: 4px;
            margin-top: 1rem;
            margin-bottom: 1rem;
        }

        /* --- CSS HOVER HEADER (DIHAPUS) --- */
        
    </style>
</head>
<body>

    <div class="app-container">
        
        <?php
            // Logika baru untuk mendeteksi link aktif secara otomatis dari URL
            $request = \Config\Services::request();
            $segment = $request->getUri()->getSegment(2); // Ambil segmen ke-2 (misal: 'dashboard' atau 'jadwal')

            $active_link = '';
            if ($segment === 'dashboard') {
                $active_link = 'dashboard';
            } elseif ($segment === 'jadwal' || $segment === 'nilai') {
                $active_link = 'jadwal';
            }
        ?>

        <!-- Sidebar Navigasi -->
        <aside class="sidebar">
            <div class="sidebar-header">
                SIAKAD FTTK
            </div>
            
            <!-- Menu Sidebar KHUSUS DOSEN -->
            <ul class="sidebar-menu">
                <li class="<?= ($active_link === 'dashboard') ? 'active' : '' ?>">
                    <a href="<?= base_url('/dosen/dashboard') ?>">Dashboard</a>
                </li>
                <li class="<?= ($active_link === 'jadwal') ? 'active' : '' ?>">
                    <a href="<?= base_url('/dosen/jadwal') ?>">Jadwal Mengajar & Isi Nilai</a>
                </li>
            </ul>
        </aside>

        <!-- Konten Utama -->
        <main class="main-content">
            
            <!-- Header Halaman (Judul & Logout) -->
            <header class="header">
                <h1 class="header-title">
                    <?= $this->renderSection('page_title', 'Dashboard') ?>
                </h1>
                <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
            </header>

            <!-- Konten spesifik per halaman (dari view anak) -->
            <section class="content-body">
                <!-- 
                  Kita pakai .page-content dari layout Dosen sebelumnya
                  agar kontennya punya box putih 
                -->
                <div class="page-content">
                    <?= $this->renderSection('content') ?>
                </div>
            </section>
        </main>
    </div>

    <!-- === SCRIPT HOVER HEADER (DIHAPUS) === -->
    
</body>
</html>


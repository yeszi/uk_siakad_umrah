<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Judul tab browser, diambil dari section 'title' -->
    <title><?= $this->renderSection('title', 'Admin Dashboard') ?> - SIAKAD FTTK</title>
    
    <style>
        /* CSS untuk layout master Admin */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            background-color: #f4f7f6;
        }
        .app-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* --- Sidebar --- */
        .sidebar {
            width: 250px;
            background-color: #2c3e50; /* Warna abu-abu gelap */
            color: white;
            padding: 1.5rem;
            flex-shrink: 0;
        }
        .sidebar-header {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #ecf0f1;
            padding-bottom: 1rem;
            border-bottom: 1px solid #34495e;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }
        .sidebar-menu li a {
            color: #bdc3c7; /* Warna teks link */
            text-decoration: none;
            display: block;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar-menu li a:hover {
            background-color: #34495e; /* Hover sedikit lebih terang */
            color: white;
        }
        /* Style 'active' (MERAH/OREN) yang Anda minta */
        .sidebar-menu li a.active {
            background-color: #e74c3c; /* Warna merah/oren */
            color: white;
            font-weight: 500;
        }

        /* --- Konten Utama --- */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            background-color: white;
            border-bottom: 1px solid #dee2e6;
        }
        .header-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            color: #343a40;
        }
        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 0.6rem 1rem;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
        }
        .content-body {
            padding: 2rem;
            flex-grow: 1;
        }
        .content-box {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        /* --- CSS Tambahan untuk Form, Tabel, Tombol --- */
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
        .btn-primary { background-color: #007bff; }
        .btn-warning { background-color: #ffc107; color: #212529; }
        .btn-danger { background-color: #dc3545; }
        .btn-sm { padding: 5px 10px; font-size: 0.8rem; }
        .btn-back { background: #6c757d; margin-bottom: 15px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            border: 1px solid #dee2e6;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 0.75rem;
            text-align: left;
            vertical-align: middle;
        }
        th { background-color: #f8f9fa; }

        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box; /* Penting */
        }
        /* Style untuk input 'number' */
        .form-control[type="number"] {
            width: 150px; /* Buat input SKS lebih kecil */
        }
        .form-group small {
            color: #6c757d;
            margin-top: 0.25rem;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 0.75rem;
            border-radius: 4px;
            margin: 1rem 0;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
        }
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>
<body>

    <div class="app-container">
        <!-- Sidebar Navigasi -->
        <aside class="sidebar">
            <div class="sidebar-header">
                SIAKAD FTTK (Admin)
            </div>
            
            <?php
                // Ambil variabel 'active_link' yang di-set oleh view anak
                $active_link = $active_link ?? 'dashboard';
            ?>

            <ul class="sidebar-menu">
                <li >
                    <a href="<?= base_url('/admin/dashboard') ?>" 
                       class="<?= ($active_link === 'dashboard') ? 'active' : '' ?>">
                       Dashboard
                    </a>
                </li>
                <li >
                    <a href="<?= base_url('/admin/user') ?>"
                       class="<?= ($active_link === 'user') ? 'active' : '' ?>">
                       Kelola User
                    </a>
                </li>
                <li >
                    <a href="<?= base_url('/admin/mahasiswa') ?>"
                       class="<?= ($active_link === 'mahasiswa') ? 'active' : '' ?>">
                       Kelola Mahasiswa
                    </a>
                </li>
                <li >
                    <a href="<?= base_url('/admin/dosen') ?>"
                       class="<?= ($active_link === 'dosen') ? 'active' : '' ?>">
                       Kelola Dosen
                    </a>
                </li>
                <!-- TAMBAHKAN LINK BARU DI SINI -->
                <li >
                    <a href="<?= base_url('/admin/matakuliah') ?>"
                       class="<?= ($active_link === 'matakuliah') ? 'active' : '' ?>">
                       Kelola Mata Kuliah
                    </a>
                </li>
                <li >
                    <a href="<?= base_url('/admin/ruangan') ?>"
                       class="<?= ($active_link === 'ruangan') ? 'active' : '' ?>">
                       Kelola Ruangan
                    </a>
                </li>
                <li >
                    <a href="<?= base_url('/admin/jadwal') ?>"
                       class="<?= ($active_link === 'jadwal') ? 'active' : '' ?>">
                       Kelola Jadwal
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Konten Utama -->
        <main class="main-content">
            <!-- Header Halaman -->
            <header class="header">
                <h1 class="header-title">
                    <!-- Judul halaman diambil dari section 'page_title' -->
                    <?= $this->renderSection('page_title', 'Admin Dashboard') ?>
                </h1>
                <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
            </header>

            <!-- Konten spesifik per halaman -->
            <section class="content-body">
                <div class="content-box">
                    <?= $this->renderSection('content') ?>
                </div>
            </section>
        </main>
    </div>

</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- 
      Judul halaman akan diisi oleh view anak
      dengan default 'SIAKAD FTTK'
    -->
    <title><?= $this->renderSection('title', 'SIAKAD FTTK') ?></title>
    
    <style>
        /* CSS untuk layout master */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            background-color: #f8f9fa;
        }
        .app-container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            padding: 1.5rem;
            flex-shrink: 0;
        }
        .sidebar-header {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #f8f9fa;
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
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar-menu li a:hover {
            background-color: #495057;
            color: white;
        }
        /* Class 'active' akan menandai menu yang sedang dibuka */
        .sidebar-menu li a.active {
            background-color: #007bff;
            color: white;
            font-weight: 500;
        }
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

        /* CSS khusus untuk box info dan tombol */
        .info-box {
            background-color: white;
            border: 1px solid #dee2e6;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.25rem;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            color: white;
            transition: background-color 0.2s;
        }
        .btn-success { background-color: #28a745; }
        .btn-success:hover { background-color: #218838; }

        /* CSS untuk KHS & KRS (dipindahkan ke sini) */
        .ipk-box {
            background-color: #e6f7ff;
            border: 1px solid #b3e0ff;
            color: #0056b3;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .ipk-box h2 { margin-top: 0; font-size: 2.5rem; }
        .ipk-box p { margin-bottom: 0; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #dee2e6;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 1rem;
            text-align: left;
        }
        th { background-color: #f8f9fa; }
        tfoot td { background-color: #f8f9fa; font-weight: bold; }

        .btn-disabled { background: #6c757d; cursor: not-allowed; }
        .message { padding: 0.75rem; border-radius: 4px; margin-top: 1rem; }
        .success-message { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error-message { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <div class="app-container">
        <!-- Sidebar Navigasi -->
        <aside class="sidebar">
            <div class="sidebar-header">
                SIAKAD FTTK
            </div>
            <!-- 
              Sidebar akan diisi oleh view anak
            -->
            <?= $this->renderSection('sidebar_menu') ?>
        </aside>

        <!-- Konten Utama -->
        <main class="main-content">
            <!-- Header Halaman -->
            <header class="header">
                <!-- 
                  Judul halaman akan diisi oleh view anak
                -->
                <h1 class="header-title">
                    <?= $this->renderSection('page_title', 'Dashboard') ?>
                </h1>
                <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
            </header>

            <!-- 
              Konten spesifik per halaman akan diisi oleh view anak
            -->
            <section class="content-body">
                <?= $this->renderSection('content') ?>
            </section>
        </main>
    </div>

</body>
</html>


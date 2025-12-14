<?= $this->extend('layouts/admin_layout') ?>

<?php $this->setVar('active_link', 'dashboard'); ?>

<?= $this->section('title') ?>
    Admin Dashboard
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    DASHBOARD
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    /* Styling agar tampilan kontras dengan background putih bawaan */
    .dashboard-area {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }

    /* HERO CARD (Banner Atas) - Warna Biru Gelap Solid */
    .hero-card {
        background: linear-gradient(135deg, #020024 0%, #090979 35%, #00d4ff 100%);
        border-radius: 15px;
        padding: 40px;
        margin-bottom: 30px;
        color: white;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        position: relative;
        overflow: hidden;
    }

    .hero-title {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
        color: #ffffff !important;
    }

    .hero-subtitle {
        font-size: 1rem;
        color: #e0e0e0;
        margin-bottom: 20px;
    }

    /* KARTU STATISTIK (Kotak Data) - Warna Gelap Solid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .stat-card {
        background-color: #1a1a2e; /* Background Gelap Pekat */
        color: white;
        padding: 25px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        border-left: 5px solid #00d4ff;
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        background-color: rgba(255,255,255,0.1);
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
    }

    .stat-icon svg {
        width: 30px;
        height: 30px;
        fill: #ffffff; 
    }

    .stat-info h3 {
        font-size: 2.5rem;
        font-weight: bold;
        margin: 0;
        color: #ffffff;
        line-height: 1;
    }

    .stat-info p {
        font-size: 0.9rem;
        margin: 5px 0 0 0;
        color: #aaa;
        text-transform: uppercase;
        font-weight: 600;
    }
</style>

<div class="dashboard-area">

    <div class="hero-card">
        <h2 class="hero-title">Selamat Datang, Admin!</h2>
        <p class="hero-subtitle">Sistem Informasi Akademik FTTK. Data statistik terbaru:</p>
    </div>

    <div class="stats-grid">
        
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            </div>
            <div class="stat-info">
                <h3><?= isset($total_mahasiswa) ? $total_mahasiswa : 0 ?></h3>
                <p>Mahasiswa</p>
            </div>
        </div>

        <div class="stat-card" style="border-left-color: #ff0055;">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24"><path d="M20 17.17L18.83 16H4V4h16v13.17zM20 2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h4v2h8v-2h4c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM9 10h6v2H9v-2zm0-3h6v2H9V7z"/></svg>
            </div>
            <div class="stat-info">
                <h3><?= isset($total_dosen) ? $total_dosen : 0 ?></h3>
                <p>Dosen</p>
            </div>
        </div>

        <div class="stat-card" style="border-left-color: #00ff88;">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z"/></svg>
            </div>
            <div class="stat-info">
                <h3><?= isset($total_ruangan) ? $total_ruangan : 0 ?></h3>
                <p>Ruangan</p>
            </div>
        </div>

        <div class="stat-card" style="border-left-color: #ffcc00;">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
            </div>
            <div class="stat-info">
                <h3><?= isset($total_jadwal) ? $total_jadwal : 0 ?></h3>
                <p>Jadwal</p>
            </div>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
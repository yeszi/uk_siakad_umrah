<!-- 1. Memakai layout master -->
<?= $this->extend('layouts/mahasiswa_layout') ?>

<!-- 2. Mengisi title -->
<?= $this->section('title') ?>
    Mahasiswa Dashboard
<?= $this->endSection() ?>

<!-- 3. Mengisi sidebar_menu (tandai 'Dashboard' sebagai active) -->
<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li><a href="<?= base_url('/mahasiswa/dashboard') ?>" class="active">Dashboard</a></li>
        <li><a href="<?= base_url('/mahasiswa/krs') ?>">Ambil KRS</a></li>
        <li><a href="<?= base_url('/mahasiswa/khs') ?>">Lihat KHS & IPK</a></li>
    </ul>
<?= $this->endSection() ?>

<!-- 4. Mengisi page_title -->
<?= $this->section('page_title') ?>
    Dashboard Mahasiswa
<?= $this->endSection() ?>

<!-- 5. Mengisi content (KONTEN BARU YANG BENAR) -->
<?= $this->section('content') ?>
    
    <!-- Box Selamat Datang -->
    <div class="info-box">
        <!-- Ambil nama dari controller -->
        <h3>Selamat Datang, <?= esc($mahasiswa['nama'] ?? 'Mahasiswa') ?>!</h3>
        <p>Anda login sebagai mahasiswa dengan NIM: <strong><?= esc($mahasiswa['nim'] ?? '-') ?></strong></p>
    </div>

    <!-- Box Ringkasan -->
    <div class="info-box">
        <h3>Ringkasan Akademik</h3>
        <!-- Ambil total SKS dari controller -->
        <p>Anda telah mengambil <strong><?= esc($total_sks_diambil) ?></strong> SKS pada semester ini.</p>
        <p>Gunakan menu di samping untuk mengelola rencana studi Anda atau melihat hasil studi.</p>
        <br>
        <a href="<?= base_url('/mahasiswa/krs') ?>" class="btn btn-success">Mulai Ambil KRS</a>
    </div>
<?= $this->endSection() ?>


<!-- Menggunakan layout dosen -->
<?= $this->extend('layouts/dosen_layout') ?>

<?php 
// --- INI PERBAIKANNYA ---
// Kita set variabel 'active_link' di sini agar bisa dibaca oleh layout.
$this->setVar('active_link', 'dashboard'); 
?>

<!-- Mengisi title (untuk tab browser) -->
<?= $this->section('title') ?>
    Dosen Dashboard
<?= $this->endSection() ?>

<!-- Mengisi page_title (untuk <h2> di header) -->
<?= $this->section('page_title') ?>
    Dashboard
<?= $this->endSection() ?>

<!-- Mengisi content -->
<?= $this->section('content') ?>
    
    <!-- Kotak Selamat Datang -->
    <div class="info-box welcome-box">
        <!-- Menampilkan Nama Dosen -->
        <h3>Selamat Datang, <?= esc($dosen['nama'] ?? 'Dosen') ?>!</h3>
        <p>Anda login sebagai dosen pengampu di SIAKAD FTTK.</p>
    </div>

    <!-- Kotak Ringkasan Fungsional -->
    <div class="info-box">
        <h3>Ringkasan</h3>
        <!-- Data $jumlah_jadwal diambil dari Dosen/DashboardController -->
        <p>Anda memiliki <strong><?= esc($jumlah_jadwal) ?></strong> jadwal mengajar yang ditugaskan pada semester ini.</p>
        <p>Silakan pilih menu <strong>"Jadwal Mengajar & Isi Nilai"</strong> di sidebar untuk melihat detail dan melakukan input nilai mahasiswa.</p>
        <br>
        <a href="<?= base_url('/dosen/jadwal') ?>" class="btn btn-info">Lihat Jadwal Saya</a>
    </div>

<?= $this->endSection() ?>


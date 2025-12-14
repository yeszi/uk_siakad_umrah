<?= $this->extend('layouts/admin_layout') ?>

<?php
   
    $this->setVar('active_link', 'dosen');
?>

<?= $this->section('title') ?>
    Kelola Dosen
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li><a href="<?= base_url('/admin/dashboard') ?>">Dashboard</a></li>
        <li><a href="<?= base_url('/admin/mahasiswa') ?>">Kelola Mahasiswa</a></li>
        <li><a href="<?= base_url('/admin/dosen') ?>" class="active">Kelola Dosen</a></li>
        <li><a href="<?= base_url('/admin/ruangan') ?>">Kelola Ruangan</a></li>
        <li><a href="<?= base_url('/admin/jadwal') ?>">Kelola Jadwal</a></li>
    </ul>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Kelola Data Dosen
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <p>
        <a href="<?= base_url('/admin/dosen/create') ?>" class="btn btn-primary">Tambah Dosen</a>
    </p>
    
    <!-- Menampilkan pesan sukses (jika ada) -->
    <?php 
    $session = session();
    if($session->getFlashdata('success')){
        echo '<div class="success-message">' . $session->getFlashdata('success') . '</div>';
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>NIDN</th>
                <th>Nama Dosen</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($dosen)) : ?>
                <?php foreach ($dosen as $dsn) : ?>
                    <tr>
                        <td><?= esc($dsn['nidn']) ?></td>
                        <td><?= esc($dsn['nama']) ?></td>
                        <td style="white-space: nowrap;">
                            <a href="<?= base_url('/admin/dosen/edit/' . $dsn['nidn']) ?>" class="btn btn-warning">Edit</a>
                            <a href="<?= base_url('/admin/dosen/delete/' . $dsn['nidn']) ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="3">Tidak ada data dosen.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?= $this->endSection() ?>

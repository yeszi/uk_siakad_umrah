<?= $this->extend('layouts/admin_layout') ?>

<?php
   
    $this->setVar('active_link', 'ruangan');
?>

<?= $this->section('title') ?>
    Kelola Ruangan
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li><a href="<?= base_url('/admin/dashboard') ?>">Dashboard</a></li>
        <li><a href="<?= base_url('/admin/mahasiswa') ?>">Kelola Mahasiswa</a></li>
        <li><a href="<?= base_url('/admin/dosen') ?>">Kelola Dosen</a></li>
        <li><a href="<?= base_url('/admin/ruangan') ?>" class="active">Kelola Ruangan</a></li>
        <li><a href="<?= base_url('/admin/jadwal') ?>">Kelola Jadwal</a></li>
    </ul>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Kelola Data Ruangan
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <p>
        <a href="<?= base_url('/admin/ruangan/create') ?>" class="btn btn-primary">Tambah Ruangan</a>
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
                <th>ID</th>
                <th>Nama Ruangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($ruangan)) : ?>
                <?php foreach ($ruangan as $rng) : ?>
                    <tr>
                        <td><?= esc($rng['id_ruangan']) ?></td>
                        <td><?= esc($rng['nama_ruangan']) ?></td>
                        <td style="white-space: nowrap;">
                            <a href="<?= base_url('/admin/ruangan/edit/' . $rng['id_ruangan']) ?>" class="btn btn-warning">Edit</a>
                            <a href="<?= base_url('/admin/ruangan/delete/' . $rng['id_ruangan']) ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="3">Tidak ada data ruangan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?= $this->endSection() ?>

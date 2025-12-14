<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'jadwal' yang aktif
    $this->setVar('active_link', 'jadwal');
?>

<?= $this->section('title') ?>
    Kelola Jadwal
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li><a href="<?= base_url('/admin/dashboard') ?>">Dashboard</a></li>
        <li><a href="<?= base_url('/admin/mahasiswa') ?>">Kelola Mahasiswa</a></li>
        <li><a href="<?= base_url('/admin/dosen') ?>">Kelola Dosen</a></li>
        <li><a href="<?= base_url('/admin/ruangan') ?>">Kelola Ruangan</a></li>
        <li><a href="<?= base_url('/admin/jadwal') ?>" class="active">Kelola Jadwal</a></li>
    </ul>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Kelola Data Jadwal Kuliah
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <p>
        <a href="<?= base_url('/admin/jadwal/create') ?>" class="btn btn-primary">Tambah Jadwal</a>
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
                <th>Kelas</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Dosen Pengampu</th>
                <th>Ruangan</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jadwal as $jdwl) : ?>
                <tr>
                    <td><?= esc($jdwl['nama_kelas']) ?></td>
                    <td><?= esc($jdwl['nama_mata_kuliah']) ?></td>
                    <td><?= esc($jdwl['sks']) ?></td>
                    <td><?= esc($jdwl['nama_dosen']) ?></td>
                    <td><?= esc($jdwl['nama_ruangan']) ?></td>
                    <td><?= esc($jdwl['hari']) ?></td>
                    <td><?= esc($jdwl['jam']) ?></td>
                    <td style="white-space: nowrap;">
                        <a href="<?= base_url('/admin/jadwal/edit/' . $jdwl['id_jadwal']) ?>" class="btn btn-warning">Edit</a>
                        <a href="<?= base_url('/admin/jadwal/delete/' . $jdwl['id_jadwal']) ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($jadwal)) : ?>
                <tr>
                    <td colspan="8">Tidak ada data jadwal.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?= $this->endSection() ?>

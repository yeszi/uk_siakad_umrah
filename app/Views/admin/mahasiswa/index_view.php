<!-- 1. Gunakan layout master -->
<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'mahasiswa' yang aktif
    $this->setVar('active_link', 'mahasiswa');
?>

<!-- 3. Set judul tab browser -->
<?= $this->section('title') ?>
    Kelola Mahasiswa
<?= $this->endSection() ?>

<!-- 4. Set judul halaman -->
<?= $this->section('page_title') ?>
    Kelola Data Mahasiswa
<?= $this->endSection() ?>

<!-- 5. Isi konten halaman -->
<?= $this->section('content') ?>
    
    <a href="<?= base_url('/admin/mahasiswa/create') ?>" class="btn btn-primary">Tambah Mahasiswa</a>

    <!-- Pesan Sukses -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="success-message">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswa as $mhs) : ?>
                    <tr>
                        <td><?= esc($mhs['nim']) ?></td>
                        <td><?= esc($mhs['nama']) ?></td>
                        <td>
                            <a href="<?= base_url('/admin/mahasiswa/edit/' . $mhs['nim']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('/admin/mahasiswa/delete/' . $mhs['nim']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($mahasiswa)) : ?>
                    <tr>
                        <td colspan="3">Tidak ada data mahasiswa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?= $this->endSection() ?>


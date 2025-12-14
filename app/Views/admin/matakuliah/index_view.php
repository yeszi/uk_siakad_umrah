<!-- 1. Gunakan layout master -->
<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'matakuliah' yang aktif
    $this->setVar('active_link', 'matakuliah');
?>

<!-- 3. Set judul tab browser -->
<?= $this->section('title') ?>
    Kelola Mata Kuliah
<?= $this->endSection() ?>

<!-- 4. Set judul halaman -->
<?= $this->section('page_title') ?>
    Kelola Data Mata Kuliah
<?= $this->endSection() ?>

<!-- 5. Isi konten halaman -->
<?= $this->section('content') ?>
    
    <a href="<?= base_url('/admin/matakuliah/create') ?>" class="btn btn-primary">Tambah Mata Kuliah</a>

    <!-- Pesan Sukses -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="success-message">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <!-- Pesan Error (jika gagal delete) -->
    <?php if(session()->getFlashdata('error')): ?>
        <div class="error-message">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mata_kuliah as $mk) : ?>
                    <tr>
                        <td><?= esc($mk['kode_mata_kuliah']) ?></td>
                        <td><?= esc($mk['nama_mata_kuliah']) ?></td>
                        <td><?= esc($mk['sks']) ?></td>
                        <td>
                            <a href="<?= base_url('/admin/matakuliah/edit/' . $mk['id_mata_kuliah']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('/admin/matakuliah/delete/' . $mk['id_mata_kuliah']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?= $this->endSection() ?>

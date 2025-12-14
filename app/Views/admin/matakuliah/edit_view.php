<!-- 1. Gunakan layout master -->
<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'matakuliah' yang aktif
    $this->setVar('active_link', 'matakuliah');
?>

<!-- 3. Set judul tab browser -->
<?= $this->section('title') ?>
    Edit Mata Kuliah
<?= $this->endSection() ?>

<!-- 4. Set judul halaman -->
<?= $this->section('page_title') ?>
    Form Edit Mata Kuliah
<?= $this->endSection() ?>

<!-- 5. Isi konten halaman -->
<?= $this->section('content') ?>
    
    <a href="<?= base_url('/admin/matakuliah') ?>" class="btn btn-back">Kembali</a>

    <!-- Tampilkan kotak error HANYA JIKA ada error -->
    <?php if (!empty(session()->getFlashdata('errors'))): ?>
        <div class="error-message">
            <?php if(is_array(session()->getFlashdata('errors'))): ?>
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <?= esc(session()->getFlashdata('errors')) ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('/admin/matakuliah/update/' . $matakuliah['id_mata_kuliah']) ?>" method="POST">
        <?= csrf_field(); ?>
        <input type="hidden" name="id_mata_kuliah" value="<?= $matakuliah['id_mata_kuliah'] ?>">
        
        <div class="form-group">
            <label for="kode_mata_kuliah">Kode Mata Kuliah</label>
            <input type="text" name="kode_mata_kuliah" class="form-control" id="kode_mata_kuliah" value="<?= old('kode_mata_kuliah', $matakuliah['kode_mata_kuliah']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="nama_mata_kuliah">Nama Mata Kuliah</label>
            <input type="text" name="nama_mata_kuliah" class="form-control" id="nama_mata_kuliah" value="<?= old('nama_mata_kuliah', $matakuliah['nama_mata_kuliah']) ?>" required>
        </div>

        <div class="form-group">
            <label for="sks">SKS</label>
            <input type="number" name="sks" class="form-control" id="sks" value="<?= old('sks', $matakuliah['sks']) ?>" required min="1" max="6">
        </div>
        
        <button type="submit" class="btn btn-warning">Update</button>
    </form>

<?= $this->endSection() ?>

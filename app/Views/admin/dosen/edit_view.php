<!-- 1. Gunakan layout master -->
<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'dosen' yang aktif
    $this->setVar('active_link', 'dosen');
?>

<!-- 3. Set judul tab browser -->
<?= $this->section('title') ?>
    Edit Dosen
<?= $this->endSection() ?>

<!-- 4. Set judul halaman -->
<?= $this->section('page_title') ?>
    Form Edit Dosen
<?= $this->endSection() ?>

<!-- 5. Isi konten halaman -->
<?= $this->section('content') ?>
    
    <a href="<?= base_url('/admin/dosen') ?>" class="btn btn-back">Kembali</a>

    <!-- Tampilkan kotak error HANYA JIKA ada error -->
    <?php if (!empty(session()->getFlashdata('errors')) || !empty(\Config\Services::validation()->getErrors())): ?>
        <div class="error-message">
            <?= \Config\Services::validation()->listErrors() ?>
            
            <?php if(session()->getFlashdata('errors')): ?>
                <?php if(is_array(session()->getFlashdata('errors'))): ?>
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <?= esc(session()->getFlashdata('errors')) ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('/admin/dosen/update/' . $dosen['nidn']) ?>" method="POST">
        <?= csrf_field(); ?>
        
        <div class="form-group">
            <label for="nidn">NIDN</label>
            <input type="text" name="nidn" class="form-control" id="nidn" value="<?= esc($dosen['nidn']) ?>" readonly>
        </div>
        
        <div class="form-group">
            <label for="nama">Nama Dosen</label>
            <input type="text" name="nama" class="form-control" id="nama" value="<?= old('nama', $dosen['nama']) ?>" required>
        </div>
        
        <button type="submit" class="btn btn-warning">Update</button>
    </form>

<?= $this->endSection() ?>


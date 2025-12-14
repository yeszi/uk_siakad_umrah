<!-- 1. Gunakan layout master -->
<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'ruangan' yang aktif
    $this->setVar('active_link', 'ruangan');
?>

<!-- 3. Set judul tab browser -->
<?= $this->section('title') ?>
    Edit Ruangan
<?= $this->endSection() ?>

<!-- 4. Set judul halaman -->
<?= $this->section('page_title') ?>
    Form Edit Ruangan
<?= $this->endSection() ?>

<!-- 5. Isi konten halaman -->
<?= $this->section('content') ?>
    
    <a href="<?= base_url('/admin/ruangan') ?>" class="btn btn-back">Kembali</a>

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

    <form action="<?= base_url('/admin/ruangan/update/' . $ruangan['id_ruangan']) ?>" method="POST">
        <?= csrf_field(); ?>
        <input type="hidden" name="id_ruangan" value="<?= $ruangan['id_ruangan'] ?>">
        
        <div class="form-group">
            <label for="nama_ruangan">Nama Ruangan</label>
            <input type="text" name="nama_ruangan" class="form-control" id="nama_ruangan" value="<?= old('nama_ruangan', $ruangan['nama_ruangan']) ?>" required>
        </div>
        
        <button type="submit" class="btn btn-warning">Update</button>
    </form>

<?= $this->endSection() ?>


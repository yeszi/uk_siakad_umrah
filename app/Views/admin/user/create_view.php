<?= $this->extend('layouts/admin_layout') ?>

<?php
    // Set 'active_link' untuk sidebar
    $this->setVar('active_link', 'user');
?>

<?= $this->section('title') ?>
    Tambah User Baru
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Tambah User Baru
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <a href="<?= base_url('/admin/user') ?>" class="btn btn-back">Kembali</a>

    <!-- 
      --- PERBAIKAN VALIDATION ERROR DI SINI ---
      Kita cek dulu apakah ada error, baru kita tampilkan di dalam box.
    -->
    <?php $validation = \Config\Services::validation(); ?>
    <?php if ($validation->getErrors()) : ?>
        <div class="error-message">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>
    <!-- --- BATAS PERBAIKAN --- -->

    <form action="<?= base_url('/admin/user/save') ?>" method="POST">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label for="nama_user">Username</label>
            <input type="text" name="nama_user" class="form-control" id="nama_user" value="<?= old('nama_user') ?>" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin" <?= (old('role') === 'admin') ? 'selected' : '' ?>>Admin</option>
                <option value="mahasiswa" <?= (old('role') === 'mahasiswa') ? 'selected' : '' ?>>Mahasiswa</option>
                <option value="dosen" <?= (old('role') === 'dosen') ? 'selected' : '' ?>>Dosen</option>
            </select>
        </div>

        <div class="form-group">
            <label for="kode_peran">Kode Peran (NIM/NIDN)</label>
            <input type="text" name="kode_peran" class="form-control" id="kode_peran" value="<?= old('kode_peran') ?>">
            <small>Kosongkan jika role adalah Admin. Wajib diisi jika role Mahasiswa/Dosen.</small>
        </div>

        <button type="submit" class="btn btn-primary">Simpan User</button>
    </form>

<?= $this->endSection() ?>


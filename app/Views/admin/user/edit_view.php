<?= $this->extend('layouts/admin_layout') ?>

<?php
   
    $this->setVar('active_link', 'user');
?>

<?= $this->section('title') ?>
    Edit User
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Edit User: <?= esc($user['nama_user']) ?>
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

    <form action="<?= base_url('/admin/user/update/' . $user['id_user']) ?>" method="POST">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label for="nama_user">Username</label>
            <input type="text" name="nama_user" class="form-control" id="nama_user" value="<?= old('nama_user', $user['nama_user']) ?>" required>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin" <?= (old('role', $user['role']) === 'admin') ? 'selected' : '' ?>>Admin</option>
                <option value="mahasiswa" <?= (old('role', $user['role']) === 'mahasiswa') ? 'selected' : '' ?>>Mahasiswa</option>
                <option value="dosen" <?= (old('role', $user['role']) === 'dosen') ? 'selected' : '' ?>>Dosen</option>
            </select>
        </div>

        <div class="form-group">
            <label for="kode_peran">Kode Peran (NIM/NIDN)</label>
            <input type="text" name="kode_peran" class="form-control" id="kode_peran" value="<?= old('kode_peran', $user['kode_peran']) ?>">
            <small>Kosongkan jika role adalah Admin. Wajib diisi jika role Mahasiswa/Dosen.</small>
        </div>
        
        <hr>

        <div class="form-group">
            <label for="password">Ganti Password</label>
            <input type="password" name="password" class="form-control" id="password">
            <small><strong>Kosongkan</strong> jika Anda tidak ingin mengganti password user ini.</small>
        </div>

        <button type="submit" class="btn btn-warning">Update User</button>
    </form>

<?= $this->endSection() ?>


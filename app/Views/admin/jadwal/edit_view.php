<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'jadwal' yang aktif
    $this->setVar('active_link', 'jadwal');
?>

<?= $this->section('title') ?>
    Edit Jadwal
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
    Form Edit Jadwal
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <div class="form-container">
        <p>
            <a href="<?= base_url('/admin/jadwal') ?>" class="btn btn-back">Kembali</a>
        </p>
        
        <!-- Menampilkan error validasi (jika ada) -->
        <?php 
        $validation = \Config\Services::validation();
        if ($validation->getErrors()) {
            echo '<div class="validation-errors"><ul>';
            foreach ($validation->getErrors() as $error) {
                echo '<li>' . esc($error) . '</li>';
            }
            echo '</ul></div>';
        }
        ?>

        <form action="<?= base_url('/admin/jadwal/update/' . $jadwal['id_jadwal']) ?>" method="POST">
            <?= csrf_field(); ?>
            <input type="hidden" name="id_jadwal" value="<?= esc($jadwal['id_jadwal']) ?>">
            
            <div class="form-group">
                <label for="id_mata_kuliah">Mata Kuliah</label>
                <select name="id_mata_kuliah" id="id_mata_kuliah">
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php foreach($mata_kuliah as $matkul): ?>
                        <option value="<?= esc($matkul['id_mata_kuliah']) ?>" <?= ($jadwal['id_mata_kuliah'] == $matkul['id_mata_kuliah']) ? 'selected' : '' ?>>
                            <?= esc($matkul['nama_mata_kuliah']) ?> (<?= esc($matkul['sks']) ?> SKS)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="nidn">Dosen Pengampu</label>
                <select name="nidn" id="nidn">
                    <option value="">-- Pilih Dosen --</option>
                    <?php foreach($dosen as $dsn): ?>
                        <option value="<?= esc($dsn['nidn']) ?>" <?= ($jadwal['nidn'] == $dsn['nidn']) ? 'selected' : '' ?>>
                            <?= esc($dsn['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="id_ruangan">Ruangan</label>
                <select name="id_ruangan" id="id_ruangan">
                    <option value="">-- Pilih Ruangan --</option>
                    <?php foreach($ruangan as $rng): ?>
                        <option value="<?= esc($rng['id_ruangan']) ?>" <?= ($jadwal['id_ruangan'] == $rng['id_ruangan']) ? 'selected' : '' ?>>
                            <?= esc($rng['nama_ruangan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nama_kelas">Nama Kelas</label>
                <input type="text" name="nama_kelas" id="nama_kelas" value="<?= esc($jadwal['nama_kelas']) ?>">
            </div>
            
            <div class="form-group">
                <label for="hari">Hari</label>
                <select name="hari" id="hari">
                    <option value="">-- Pilih Hari --</option>
                    <option value="Senin" <?= ($jadwal['hari'] == 'Senin') ? 'selected' : '' ?>>Senin</option>
                    <option value="Selasa" <?= ($jadwal['hari'] == 'Selasa') ? 'selected' : '' ?>>Selasa</option>
                    <option value="Rabu" <?= ($jadwal['hari'] == 'Rabu') ? 'selected' : '' ?>>Rabu</option>
                    <option value="Kamis" <?= ($jadwal['hari'] == 'Kamis') ? 'selected' : '' ?>>Kamis</option>
                    <option value="Jumat" <?= ($jadwal['hari'] == 'Jumat') ? 'selected' : '' ?>>Jumat</option>
                    <option value="Sabtu" <?= ($jadwal['hari'] == 'Sabtu') ? 'selected' : '' ?>>Sabtu</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="jam">Jam</label>
                <input type="text" name="jam" id="jam" value="<?= esc($jadwal['jam']) ?>">
            </div>
            
            <button type="submit" class="btn btn-submit" style="background-color: #ffc107; color: black;">Update</button>
        </form>
    </div>
<?= $this->endSection() ?>

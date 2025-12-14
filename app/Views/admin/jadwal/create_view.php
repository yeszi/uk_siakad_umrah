<!-- 1. Gunakan layout master -->
<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'jadwal' yang aktif
    $this->setVar('active_link', 'jadwal');
?>

<!-- 3. Set judul tab browser -->
<?= $this->section('title') ?>
    Tambah Jadwal
<?= $this->endSection() ?>

<!-- 4. Set judul halaman -->
<?= $this->section('page_title') ?>
    Form Tambah Jadwal
<?= $this->endSection() ?>

<!-- 5. Isi konten halaman -->
<?= $this->section('content') ?>
    
    <a href="<?= base_url('/admin/jadwal') ?>" class="btn btn-back">Kembali</a>
    
    <!-- 
      --- PERBAIKAN DI SINI ---
      Tampilkan kotak error HANYA JIKA ada error
    -->
    <?php if (!empty(session()->getFlashdata('errors')) || !empty(\Config\Services::validation()->getErrors())): ?>
        <div class="error-message">
            <?= \Config\Services::validation()->listErrors() ?>
            
            <!-- Menampilkan error flashdata (jika ada) -->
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
    <!-- --- BATAS PERBAIKAN --- -->

    <form action="<?= base_url('/admin/jadwal/save') ?>" method="POST">
        <?= csrf_field(); ?>
        
        <div class="form-group">
            <label for="id_mata_kuliah">Mata Kuliah</label>
            <select name="id_mata_kuliah" id="id_mata_kuliah" class="form-control" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <?php foreach ($mata_kuliah as $mk): ?>
                    <option value="<?= $mk['id_mata_kuliah'] ?>" <?= (old('id_mata_kuliah') == $mk['id_mata_kuliah']) ? 'selected' : '' ?>>
                        <?= esc($mk['nama_mata_kuliah']) ?> (<?= esc($mk['sks']) ?> SKS)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nidn">Dosen Pengampu</label>
            <select name="nidn" id="nidn" class="form-control" required>
                <option value="">-- Pilih Dosen --</option>
                <?php foreach ($dosen as $dsn): ?>
                    <option value="<?= $dsn['nidn'] ?>" <?= (old('nidn') == $dsn['nidn']) ? 'selected' : '' ?>>
                        <?= esc($dsn['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_ruangan">Ruangan</label>
            <select name="id_ruangan" id="id_ruangan" class="form-control" required>
                <option value="">-- Pilih Ruangan --</option>
                <?php foreach ($ruangan as $rg): ?>
                    <option value="<?= $rg['id_ruangan'] ?>" <?= (old('id_ruangan') == $rg['id_ruangan']) ? 'selected' : '' ?>>
                        <?= esc($rg['nama_ruangan']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nama_kelas">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" id="nama_kelas" value="<?= old('nama_kelas') ?>" placeholder="Contoh: A, B, 23A1" required>
        </div>

        <div class="form-group">
            <label for="hari">Hari</label>
            <select name="hari" id="hari" class="form-control" required>
                <option value="" <?= (old('hari') == '') ? 'selected' : '' ?>>-- Pilih Hari --</option>
                <option value="Senin" <?= (old('hari') == 'Senin') ? 'selected' : '' ?>>Senin</option>
                <option value="Selasa" <?= (old('hari') == 'Selasa') ? 'selected' : '' ?>>Selasa</option>
                <option value="Rabu" <?= (old('hari') == 'Rabu') ? 'selected' : '' ?>>Rabu</option>
                <option value="Kamis" <?= (old('hari') == 'Kamis') ? 'selected' : '' ?>>Kamis</option>
                <option value="Jumat" <?= (old('hari') == 'Jumat') ? 'selected' : '' ?>>Jumat</option>
                <option value="Sabtu" <?= (old('hari') == 'Sabtu') ? 'selected' : '' ?>>Sabtu</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="jam">Jam</label>
            <input type="text" name="jam" class="form-control" id="jam" value="<?= old('jam') ?>" placeholder="Contoh: 08:00 - 10:30" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>

<?= $this->endSection() ?>



<!-- 1. Memakai layout master -->
<?= $this->extend('layouts/mahasiswa_layout') ?>

<!-- 2. Mengisi title -->
<?= $this->section('title') ?>
    Ambil KRS
<?= $this->endSection() ?>

<!-- 3. Mengisi sidebar_menu (tandai 'Ambil KRS' sebagai active) -->
<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li><a href="<?= base_url('/mahasiswa/dashboard') ?>">Dashboard</a></li>
        <li><a href="<?= base_url('/mahasiswa/krs') ?>" class="active">Ambil KRS</a></li>
        <li><a href="<?= base_url('/mahasiswa/khs') ?>">Lihat KHS & IPK</a></li>
    </ul>
<?= $this->endSection() ?>

<!-- 4. Mengisi page_title -->
<?= $this->section('page_title') ?>
    Ambil Kartu Rencana Studi (KRS)
<?= $this->endSection() ?>

<!-- 5. Mengisi content (ISI KONTEN LAMA ANDA) -->
<?= $this->section('content') ?>
    
    <!-- Menampilkan pesan sukses/error (jika ada) -->
    <?php 
    $session = session();
    if($session->getFlashdata('success')){
        echo '<div class="message success-message">' . $session->getFlashdata('success') . '</div>';
    }
    if($session->getFlashdata('error')){
        echo '<div class="message error-message">' . $session->getFlashdata('error') . '</div>';
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>Kelas</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Dosen Pengampu</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Ruangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($semua_jadwal as $jdwl) : ?>
                <tr>
                    <td><?= esc($jdwl['nama_kelas']) ?></td>
                    <td><?= esc($jdwl['nama_mata_kuliah']) ?></td>
                    <td><?= esc($jdwl['sks']) ?></td>
                    <td><?= esc($jdwl['nama_dosen']) ?></td>
                    <td><?= esc($jdwl['hari']) ?></td>
                    <td><?= esc($jdwl['jam']) ?></td>
                    <td><?= esc($jdwl['nama_ruangan']) ?></td>
                    <td>
                        <?php if (in_array($jdwl['id_jadwal'], $jadwal_diambil_ids)) : ?>
                            <span class="btn btn-disabled">Sudah Diambil</span>
                        <?php else : ?>
                            <a href="<?= base_url('/mahasiswa/krs/ambil/' . $jdwl['id_jadwal']) ?>" 
                               class="btn btn-success" 
                               onclick="return confirm('Yakin ingin mengambil mata kuliah ini?')">
                               Ambil
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($semua_jadwal)) : ?>
                <tr>
                    <td colspan="8">Belum ada jadwal kuliah yang dibuka oleh Admin.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?= $this->endSection() ?>


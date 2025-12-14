<!-- Menggunakan layout dosen -->
<?= $this->extend('layouts/dosen_layout') ?>

<?php 
// --- INI PERBAIKANNYA ---
// Memberi tahu layout bahwa link 'jadwal' harus aktif
$this->setVar('active_link', 'jadwal'); 
?>

<!-- Mengisi title (untuk tab browser) -->
<?= $this->section('title') ?>
    Jadwal Mengajar
<?= $this->endSection() ?>

<!-- Mengisi page_title (untuk <h2> di header) -->
<?= $this->section('page_title') ?>
    Jadwal Mengajar Anda
<?= $this->endSection() ?>

<!-- Mengisi content -->
<?= $this->section('content') ?>
    
    <!-- Menampilkan pesan sukses (jika ada, misal setelah update nilai) -->
    <?php 
    $session = session();
    if($session->getFlashdata('success')){
        echo '<div class="success-message">' . $session->getFlashdata('success') . '</div>';
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>Kelas</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Ruangan</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Loop data $jadwal_mengajar yang dikirim dari Controller -->
            <?php foreach ($jadwal_mengajar as $jdwl) : ?>
                <tr>
                    <td><?= esc($jdwl['nama_kelas']) ?></td>
                    <td><?= esc($jdwl['nama_mata_kuliah']) ?></td>
                    <td><?= esc($jdwl['sks']) ?></td>
                    <td><?= esc($jdwl['nama_ruangan']) ?></td>
                    <td><?= esc($jdwl['hari']) ?></td>
                    <td><?= esc($jdwl['jam']) ?></td>
                    <td>
                        <!-- Link ke halaman 'isi nilai' -->
                        <a href="<?= base_url('/dosen/nilai/kelas/' . $jdwl['id_jadwal']) ?>" class="btn btn-info">
                            Lihat Mahasiswa & Isi Nilai
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <!-- Baris jika data kosong -->
            <?php if (empty($jadwal_mengajar)) : ?>
                <tr>
                    <td colspan="7">Anda tidak memiliki jadwal mengajar yang ditugaskan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

<?= $this->endSection() ?>


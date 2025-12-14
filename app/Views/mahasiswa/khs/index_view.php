<!-- 1. Memakai layout master -->
<?= $this->extend('layouts/mahasiswa_layout') ?>

<!-- 2. Mengisi title -->
<?= $this->section('title') ?>
    Kartu Hasil Studi (KHS)
<?= $this->endSection() ?>

<!-- 3. Mengisi sidebar_menu (tandai 'Lihat KHS' sebagai active) -->
<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li><a href="<?= base_url('/mahasiswa/dashboard') ?>">Dashboard</a></li>
        <li><a href="<?= base_url('/mahasiswa/krs') ?>">Ambil KRS</a></li>
        <li><a href="<?= base_url('/mahasiswa/khs') ?>" class="active">Lihat KHS & IPK</a></li>
    </ul>
<?= $this->endSection() ?>

<!-- 4. Mengisi page_title -->
<?= $this->section('page_title') ?>
    Kartu Hasil Studi (KHS)
<?= $this->endSection() ?>

<!-- 5. Mengisi content (ISI KONTEN LAMA ANDA) -->
<?= $this->section('content') ?>
    
    <!-- KOTAK IPK -->
    <div class="ipk-box">
        <p>Indeks Prestasi Kumulatif (IPK) Anda:</p>
        <h2><?= esc($ipk) ?></h2>
        <p>
            (Total Mutu: <strong><?= number_format($total_mutu_x_sks, 2) ?></strong> / 
            Total SKS: <strong><?= esc($total_sks) ?></strong>)
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Nilai Huruf</th>
                <th>Nilai Angka</th>
                <th>Bobot (Mutu x SKS)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($khs as $matkul) : ?>
                <tr>
                    <td><?= esc($matkul['kode_mata_kuliah']) ?></td>
                    <td><?= esc($matkul['nama_mata_kuliah']) ?></td>
                    <td><?= esc($matkul['sks']) ?></td>
                    <td><?= esc($matkul['nilai_huruf'] ?? '-') ?></td>
                    <td><?= esc($matkul['nilai_angka'] ?? '-') ?></td>
                    
                    <?php
                        $bobot = 0;
                        if ($matkul['nilai_mutu'] !== null) {
                            $bobot = (int)$matkul['sks'] * (float)$matkul['nilai_mutu'];
                        }
                    ?>
                    <td><?= number_format($bobot, 2) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($khs)) : ?>
                <tr>
                    <td colspan="6">Belum ada data KHS.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" style="text-align: right;"><strong>Total (Sudah Dinilai):</strong></td>
                <td><strong><?= esc($total_sks) ?></strong></td>
                <td colspan="2"></td>
                <td><strong><?= number_format($total_mutu_x_sks, 2) ?></strong></td>
            </tr>
        </tfoot>
    </table>
<?= $this->endSection() ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dosen - Isi Nilai</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; background-color: #f9f9f9; }
        .container { max-width: 1200px; margin: 0 auto; background: #fff; border: 1px solid #ccc; padding: 1.5rem; border-radius: 8px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 1rem; margin-bottom: 1rem;}
        .logout-btn { background: #dc3545; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; }
        .btn { padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; color: white; }
        .btn-back { background: #6c757d; }
        .btn-submit { background: #28a745; border: none; font-size: 1rem; cursor: pointer; margin-top: 1rem; }
        
        /* Info kelas */
        .info-kelas { background: #e2e3e5; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        
        /* Tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ddd; padding: 0.75rem; text-align: left; }
        th { background-color: #f4f4f4; }
        td input { width: 90%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>
    
    <div class="container">
        <div class="header">
            <h2>DOSEN DASHBOARD</h2>
            <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
        </div>
        
        <a href="<?= base_url('/dosen/jadwal') ?>" class="btn btn-back">Kembali ke Jadwal</a>
        
        <?php if ($info_jadwal) : ?>
            <div class="info-kelas">
                <h4>Isi Nilai untuk Kelas:</h4>
                <p>
                    <strong>Mata Kuliah:</strong> <?= esc($info_jadwal['nama_mata_kuliah']) ?> (<?= esc($info_jadwal['sks']) ?> SKS) <br>
                    <strong>Kelas:</strong> <?= esc($info_jadwal['nama_kelas']) ?> | 
                    <strong>Hari:</strong> <?= esc($info_jadwal['hari']) ?>, <?= esc($info_jadwal['jam']) ?> | 
                    <strong>Ruang:</strong> <?= esc($info_jadwal['nama_ruangan']) ?>
                </p>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/dosen/nilai/save') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="id_jadwal" value="<?= esc($info_jadwal['id_jadwal'] ?? '') ?>">

            <table>
                <thead>
                    <tr>
                        <th style="width: 15%;">NIM</th>
                        <th style="width: 45%;">Nama Mahasiswa</th>
                        <th style="width: 20%;">Nilai Angka</th>
                        <th style="width: 20%;">Nilai Huruf</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswa_di_kelas as $mhs) : ?>
                        <tr>
                            <td><?= esc($mhs['nim']) ?></td>
                            <td><?= esc($mhs['nama']) ?></td>
                            <td>
                                <input type="text" 
                                       name="nilai[<?= esc($mhs['id_rencana_studi']) ?>][nilai_angka]" 
                                       value="<?= esc($mhs['nilai_angka'] ?? '') ?>">
                            </td>
                            <td>
                                <input type="text" 
                                       name="nilai[<?= esc($mhs['id_rencana_studi']) ?>][nilai_huruf]" 
                                       value="<?= esc($mhs['nilai_huruf'] ?? '') ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($mahasiswa_di_kelas)) : ?>
                        <tr>
                            <td colspan="4">Belum ada mahasiswa yang mengambil kelas ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if (!empty($mahasiswa_di_kelas)) : ?>
                <button type="submit" class="btn btn-submit">Simpan Semua Perubahan Nilai</button>
            <?php endif; ?>

        </form> </div>

</body>
</html>
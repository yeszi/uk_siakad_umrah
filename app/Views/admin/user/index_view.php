<?= $this->extend('layouts/admin_layout') ?>



<?php

  $this->setVar('active_link', 'user');
?>

<?= $this->section('title') ?>
    Kelola User
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Kelola User
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <a href="<?= base_url('/admin/user/create') ?>" class="btn btn-primary">Tambah User</a>

    <!-- Pesan Sukses -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="success-message">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Kode Peran (NIM/NIDN)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) : ?>
                    <tr>
                        <td><?= esc($user['nama_user']) ?></td>
                        <td><?= esc($user['role']) ?></td>
                        <td><?= esc($user['kode_peran']) ?></td>
                        <td>
                            <!-- 
                              --- PERBAIKAN SYNTAX ERROR DI SINI ---
                              Menghapus tanda kutip (') yang berlebih sebelum . $user['id_user']
                            -->
                            <a href="<?= base_url('/admin/user/edit/' . $user['id_user']) ?>" class="btn btn-warning btn-sm">Edit / Ganti Password</a>
                            
                            <!-- Jangan biarkan user menghapus dirinya sendiri -->
                            <?php if(session()->get('id_user') != $user['id_user']): ?>
                                <!-- 
                                  --- PERBAIKAN SYNTAX ERROR DI SINI ---
                                  Menghapus tanda kutip (') yang berlebih sebelum . $user['id_user']
                                -->
                                <a href="<?= base_url('/admin/user/delete/' . $user['id_user']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?= $this->endSection() ?>


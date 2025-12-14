<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelJadwal extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel jadwal
        $this->forge->addField([
            'id_jadwal' => [ // Mengganti 'id' menjadi 'id_jadwal' agar lebih jelas
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_kelas' => [
                'type'       => 'VARCHAR',
                'constraint' => 20, // Misal: 'A', 'B', 'Malam', '23A1'
            ],
            'id_mata_kuliah' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'id_ruangan' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'nidn' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'hari' => [
                'type'       => 'VARCHAR',
                'constraint' => 10, // 'Senin', 'Selasa', dll.
            ],
            'jam' => [
                'type'       => 'VARCHAR',
                'constraint' => 20, // Misal: '08:00 - 10:30'
            ],
        ]);

        // Menjadikan 'id_jadwal' sebagai Primary Key
        $this->forge->addKey('id_jadwal', true);

        // --- Mendefinisikan Foreign Keys ---

        // Relasi ke tabel mata_kuliah
        $this->forge->addForeignKey(
            'id_mata_kuliah', // Kolom di tabel ini (jadwal)
            'mata_kuliah',    // Nama tabel target
            'id_mata_kuliah', // Kolom di tabel target
            'CASCADE',        // ON UPDATE
            'NO ACTION'       // ON DELETE
        );

        // Relasi ke tabel ruangan
        $this->forge->addForeignKey(
            'id_ruangan',     // Kolom di tabel ini
            'ruangan',        // Nama tabel target
            'id_ruangan',     // Kolom di tabel target
            'CASCADE',        // ON UPDATE
            'NO ACTION'       // ON DELETE
        );

        // Relasi ke tabel dosen
        $this->forge->addForeignKey(
            'nidn',           // Kolom di tabel ini
            'dosen',          // Nama tabel target
            'nidn',           // Kolom di tabel target
            'CASCADE',        // ON UPDATE
            'NO ACTION'       // ON DELETE
        );

        // Membuat tabel 'jadwal'
        $this->forge->createTable('jadwal');
    }

    public function down()
    {
        // Menghapus tabel 'jadwal' jika migration di-rollback
        $this->forge->dropTable('jadwal');
    }
}
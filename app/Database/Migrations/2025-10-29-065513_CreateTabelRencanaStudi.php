<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelRencanaStudi extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel rencana_studi
        $this->forge->addField([
            'id_rencana_studi' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nim' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'id_jadwal' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'nilai_angka' => [
                'type'       => 'FLOAT', // Menggunakan FLOAT untuk nilai (misal: 85.5)
                'null'       => true,  // Boleh NULL saat awal dibuat
            ],
            'nilai_huruf' => [
                'type'       => 'VARCHAR',
                'constraint' => 2,   // 'A', 'B+', 'C', dll.
                'null'       => true, // Boleh NULL saat awal dibuat
            ],
        ]);

        // Menjadikan 'id_rencana_studi' sebagai Primary Key
        $this->forge->addKey('id_rencana_studi', true);

        // --- Mendefinisikan Foreign Keys ---

        // Relasi ke tabel mahasiswa
        $this->forge->addForeignKey(
            'nim',        // Kolom di tabel ini
            'mahasiswa',  // Nama tabel target
            'nim',        // Kolom di tabel target
            'CASCADE',    // ON UPDATE
            'CASCADE'     // ON DELETE (Jika mahasiswa dihapus, KRS-nya ikut terhapus)
        );

        // Relasi ke tabel jadwal
        $this->forge->addForeignKey(
            'id_jadwal',  // Kolom di tabel ini
            'jadwal',     // Nama tabel target
            'id_jadwal',  // Kolom di tabel target
            'CASCADE',    // ON UPDATE
            'CASCADE'     // ON DELETE (Jika jadwal dihapus, KRS-nya ikut terhapus)
        );

        // Membuat tabel 'rencana_studi'
        $this->forge->createTable('rencana_studi');
    }

    public function down()
    {
        // Menghapus tabel 'rencana_studi' jika migration di-rollback
        $this->forge->dropTable('rencana_studi');
    }
}
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelUser extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel user
        $this->forge->addField([
            'id_user' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_user' => [ // Ini akan jadi username untuk login
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true, // Username tidak boleh sama
            ],
            'password_hash' => [ // Kolom PENTING untuk login
                'type'       => 'VARCHAR',
                'constraint' => 255, // Untuk menyimpan hasil hash password
            ],
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'mahasiswa', 'dosen'],
                'default'    => 'mahasiswa',
            ],
            'kode_peran' => [ // Untuk simpan NIM atau NIDN
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true, // Admin mungkin tidak punya kode_peran
            ],
        ]);

        // Menjadikan 'id_user' sebagai Primary Key
        $this->forge->addKey('id_user', true);

        // Membuat tabel 'user'
        $this->forge->createTable('user');
    }

    public function down()
    {
        // Menghapus tabel 'user' jika migration di-rollback
        $this->forge->dropTable('user');
    }
}
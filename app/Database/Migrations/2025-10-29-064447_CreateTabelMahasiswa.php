<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelMahasiswa extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel mahasiswa
        $this->forge->addField([
            'nim' => [
                'type'       => 'VARCHAR',
                'constraint' => 10, // Sesuai dengan NIM Anda (2301020070), 10 karakter
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
        ]);

        // Menjadikan 'nim' sebagai Primary Key
        $this->forge->addKey('nim', true);

        // Membuat tabel 'mahasiswa'

        $this->forge->createTable('mahasiswa');
    }

    public function down()
    {
        // Menghapus tabel 'mahasiswa' jika migration di-rollback
        $this->forge->dropTable('mahasiswa');
    }
}
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelDosen extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel dosen
        $this->forge->addField([
            'nidn' => [
                'type'       => 'VARCHAR',
                'constraint' => 20, // NIDN bisa jadi panjang, kita pakai VARCHAR
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
        ]);

        // Menjadikan 'nidn' sebagai Primary Key
        $this->forge->addKey('nidn', true);

        // Membuat tabel 'dosen'
        $this->forge->createTable('dosen');
    }

    public function down()
    {
        // Menghapus tabel 'dosen' jika migration di-rollback
        $this->forge->dropTable('dosen');
    }
}
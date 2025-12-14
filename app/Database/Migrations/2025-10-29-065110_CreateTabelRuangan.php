<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelRuangan extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel ruangan
        $this->forge->addField([
            'id_ruangan' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_ruangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
        ]);

        // Menjadikan 'id_ruangan' sebagai Primary Key
        $this->forge->addKey('id_ruangan', true);

        // Membuat tabel 'ruangan'
        $this->forge->createTable('ruangan');
    }

    public function down()
    {
        // Menghapus tabel 'ruangan' jika migration di-rollback
        $this->forge->dropTable('ruangan');
    }
}
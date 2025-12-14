<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelMataKuliah extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel mata_kuliah
        $this->forge->addField([
            'id_mata_kuliah' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_mata_kuliah' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'nama_mata_kuliah' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'sks' => [
                'type'       => 'INT',
                'constraint' => 1, // SKS biasanya 1-4
            ],
        ]);

        // Menjadikan 'id_mata_kuliah' sebagai Primary Key
        $this->forge->addKey('id_mata_kuliah', true);

        // Membuat tabel 'mata_kuliah'
        $this->forge->createTable('mata_kuliah');
    }

    public function down()
    {
        // Menghapus tabel 'mata_kuliah' jika migration di-rollback
        $this->forge->dropTable('mata_kuliah');
    }
}
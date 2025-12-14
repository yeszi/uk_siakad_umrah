<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTabelNilaiMutu extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel nilai_mutu
        $this->forge->addField([
            'nilai_huruf' => [
                'type'       => 'VARCHAR',
                'constraint' => 2, // 'A', 'B+', 'C'
            ],
            'nilai_mutu' => [
                'type' => 'DECIMAL', // Pakai DECIMAL untuk presisi IPK
                'constraint' => '3,2', // Misal: 4.00, 3.50
            ],
        ]);

        // Menjadikan 'nilai_huruf' sebagai Primary Key
        $this->forge->addKey('nilai_huruf', true);

        // Membuat tabel 'nilai_mutu'
        $this->forge->createTable('nilai_mutu');
    }

    public function down()
    {
        // Menghapus tabel 'nilai_mutu' jika migration di-rollback
        $this->forge->dropTable('nilai_mutu');
    }
}
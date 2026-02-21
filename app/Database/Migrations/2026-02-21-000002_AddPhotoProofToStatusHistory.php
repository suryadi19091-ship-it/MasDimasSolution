<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPhotoProofToStatusHistory extends Migration
{
    public function up()
    {
        $this->forge->addColumn('request_status_history', [
            'photo_proof' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'notes',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('request_status_history', 'photo_proof');
    }
}

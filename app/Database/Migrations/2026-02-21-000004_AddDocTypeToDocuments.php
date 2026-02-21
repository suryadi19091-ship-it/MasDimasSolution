<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDocTypeToDocuments extends Migration
{
    public function up()
    {
        $this->forge->addColumn('documents', [
            'doc_type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'requirement_id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('documents', 'doc_type');
    }
}

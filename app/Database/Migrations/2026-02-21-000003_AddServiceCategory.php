<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddServiceCategory extends Migration
{
    public function up()
    {
        $this->forge->addColumn('services', [
            'service_category' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'is_active',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('services', 'service_category');
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAllowedTypesToServiceRequirements extends Migration
{
    public function up()
    {
        $this->forge->addColumn('service_requirements', [
            'allowed_types' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'default'    => 'pdf,jpg,jpeg,png',
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('service_requirements', 'allowed_types');
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentFieldsToServiceRequests extends Migration
{
    public function up()
    {
        $this->forge->addColumn('service_requests', [
            'no_polisi' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'after' => 'service_id',
            ],
            'stnk_front_photo' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'no_polisi',
            ],
            'estimated_tax' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => true,
                'after' => 'stnk_front_photo',
            ],
            'service_fee' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => true,
                'after' => 'estimated_tax',
            ],
            'total_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => true,
                'after' => 'service_fee',
            ],
            'payment_method' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'after' => 'total_amount',
            ],
            'payment_proof' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'payment_method',
            ],
            'payment_status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'default' => 'unpaid',
                'after' => 'payment_proof',
            ],
        ]);

        // Change status from ENUM to VARCHAR to support more statuses
        $this->forge->modifyColumn('service_requests', [
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'menunggu_estimasi',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('service_requests', [
            'no_polisi',
            'stnk_front_photo',
            'estimated_tax',
            'service_fee',
            'total_amount',
            'payment_method',
            'payment_proof',
            'payment_status',
        ]);
    }
}

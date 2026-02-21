<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'setting_key' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'setting_value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'setting_type' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'text',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('setting_key');
        $this->forge->createTable('payment_settings');

        // Insert default settings
        $db = \Config\Database::connect();
        $db->table('payment_settings')->insertBatch([
            [
                'setting_key' => 'qris_image',
                'setting_value' => null,
                'setting_type' => 'image',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'bank_accounts',
                'setting_value' => json_encode([
                    ['bank' => 'BCA', 'account_number' => '1234567890', 'account_name' => 'Mas Dimas Solutions'],
                    ['bank' => 'BRI', 'account_number' => '0987654321', 'account_name' => 'Mas Dimas Solutions'],
                ]),
                'setting_type' => 'json',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('payment_settings');
    }
}

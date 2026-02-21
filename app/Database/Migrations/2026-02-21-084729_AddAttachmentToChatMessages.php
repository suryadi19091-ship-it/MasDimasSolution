<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAttachmentToChatMessages extends Migration
{
    public function up()
    {
        $fields = [
            'attachment' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
                'after' => 'message', // Place it after the message column
            ]
        ];
        $this->forge->addColumn('chat_messages', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('chat_messages', 'attachment');
    }
}

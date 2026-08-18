<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMembersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'member_id' => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'full_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 20],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'emergency_contact' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['active', 'expiring', 'inactive'], 'default' => 'active'],
            'join_date' => ['type' => 'DATE'],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('member_id');
        $this->forge->addKey('email');
        $this->forge->addKey('status');
        $this->forge->createTable('members');
    }

    public function down()
    {
        $this->forge->dropTable('members', true);
    }
}
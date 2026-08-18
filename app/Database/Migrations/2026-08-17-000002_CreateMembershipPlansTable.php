<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMembershipPlansTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'plan_name' => ['type' => 'VARCHAR', 'constraint' => 50],
            'plan_type' => ['type' => 'ENUM', 'constraint' => ['monthly', 'quarterly', 'annual', 'walkin']],
            'price' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'duration_days' => ['type' => 'INT', 'constraint' => 11],
            'description' => ['type' => 'TEXT', 'null' => true],
            'is_active' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('plan_type');
        $this->forge->createTable('membership_plans');
    }

    public function down()
    {
        $this->forge->dropTable('membership_plans', true);
    }
}
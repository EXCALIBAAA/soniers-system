<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMemberMembershipsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'member_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'plan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'start_date' => ['type' => 'DATE'],
            'end_date' => ['type' => 'DATE'],
            'renewal_date' => ['type' => 'DATE', 'null' => true],
            'auto_renew' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'renewal_reminder' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'promo_notifications' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'status' => ['type' => 'ENUM', 'constraint' => ['active', 'expired', 'cancelled'], 'default' => 'active'],
            'payment_method' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'payment_reference' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['member_id', 'status']);
        $this->forge->addKey('end_date');
        $this->forge->addForeignKey('member_id', 'members', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('plan_id', 'membership_plans', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('member_memberships');
    }

    public function down()
    {
        $this->forge->dropTable('member_memberships', true);
    }
}
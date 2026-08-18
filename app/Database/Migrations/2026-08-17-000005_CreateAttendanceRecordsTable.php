<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAttendanceRecordsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'member_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'member_membership_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'check_in_date' => ['type' => 'DATE'],
            'check_in_time' => ['type' => 'TIME'],
            'check_type' => ['type' => 'ENUM', 'constraint' => ['member', 'walkin']],
            'member_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'plan_name' => ['type' => 'VARCHAR', 'constraint' => 50],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('check_in_date');
        $this->forge->addKey('member_id');
        $this->forge->addKey('check_type');
        $this->forge->addKey(['check_in_date', 'check_in_time']);
        $this->forge->addForeignKey('member_id', 'members', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('member_membership_id', 'member_memberships', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('attendance_records');
    }

    public function down()
    {
        $this->forge->dropTable('attendance_records', true);
    }
}
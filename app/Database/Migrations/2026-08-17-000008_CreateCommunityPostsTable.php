<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCommunityPostsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'member_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'content' => ['type' => 'TEXT'],
            'status' => ['type' => 'ENUM', 'constraint' => ['pending', 'published', 'rejected'], 'default' => 'pending'],
            'reviewed_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'reviewed_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->addKey('member_id');
        $this->forge->addForeignKey('member_id', 'members', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('reviewed_by', 'admins', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('community_posts');
    }

    public function down()
    {
        $this->forge->dropTable('community_posts', true);
    }
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class CommunityPostModel extends Model
{
    protected $table = 'community_posts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['member_id', 'content', 'status', 'reviewed_by', 'reviewed_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    protected $useAutoIncrement = true;
}
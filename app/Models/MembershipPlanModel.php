<?php

namespace App\Models;

use CodeIgniter\Model;

class MembershipPlanModel extends Model
{
    protected $table = 'membership_plans';
    protected $primaryKey = 'id';
    protected $allowedFields = ['plan_name', 'plan_type', 'price', 'duration_days', 'description', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    protected $useAutoIncrement = true;
}
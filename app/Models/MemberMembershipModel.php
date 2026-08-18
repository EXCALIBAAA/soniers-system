<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberMembershipModel extends Model
{
    protected $table = 'member_memberships';
    protected $primaryKey = 'id';
    protected $allowedFields = ['member_id', 'plan_id', 'start_date', 'end_date', 'renewal_date', 'auto_renew', 'renewal_reminder', 'promo_notifications', 'status', 'payment_method', 'payment_reference'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $useAutoIncrement = true;
}
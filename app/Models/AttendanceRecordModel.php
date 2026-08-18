<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceRecordModel extends Model
{
    protected $table = 'attendance_records';
    protected $primaryKey = 'id';
    protected $allowedFields = ['member_id', 'member_membership_id', 'check_in_date', 'check_in_time', 'check_type', 'member_name', 'plan_name'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    protected $useAutoIncrement = true;
}
<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\AdminModel;
use App\Models\MembershipPlanModel;
use App\Models\MemberModel;
use App\Models\MemberMembershipModel;
use App\Models\AttendanceRecordModel;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seed Admins
        $adminModel = new AdminModel();
        $adminModel->insert([
            'username' => 'admin',
            'email' => 'admin@soniers.com',
            'password_hash' => password_hash('password', PASSWORD_DEFAULT),
            'full_name' => 'System Administrator',
            'role' => 'super_admin',
            'is_active' => 1,
        ]);

        // Seed Membership Plans
        $planModel = new MembershipPlanModel();
        $planModel->insertBatch([
            [
                'plan_name' => 'Monthly Unlimited',
                'plan_type' => 'monthly',
                'price' => 500.00,
                'duration_days' => 30,
                'description' => 'Unlimited gym access for 30 days',
                'is_active' => 1,
            ],
            [
                'plan_name' => 'Quarterly Plan',
                'plan_type' => 'quarterly',
                'price' => 1350.00,
                'duration_days' => 90,
                'description' => '3 months unlimited access',
                'is_active' => 1,
            ],
            [
                'plan_name' => 'Annual Plan',
                'plan_type' => 'annual',
                'price' => 4800.00,
                'duration_days' => 365,
                'description' => '12 months unlimited access with savings',
                'is_active' => 1,
            ],
            [
                'plan_name' => 'Walk-In Session',
                'plan_type' => 'walkin',
                'price' => 50.00,
                'duration_days' => 1,
                'description' => 'Single day access',
                'is_active' => 1,
            ],
        ]);

        // Seed Members
        $memberModel = new MemberModel();
        $member1Id = $memberModel->insert([
            'member_id' => 'SFG-00142',
            'full_name' => 'Juan Dela Cruz',
            'email' => 'juan.delacruz@email.com',
            'phone' => '+63 917 000 0000',
            'password_hash' => password_hash('password', PASSWORD_DEFAULT),
            'emergency_contact' => 'Maria Dela Cruz - +63 918 111 2222',
            'status' => 'active',
            'join_date' => '2026-01-14',
        ]);

        $member2Id = $memberModel->insert([
            'member_id' => 'SFG-00143',
            'full_name' => 'Maria Santos',
            'email' => 'maria.santos@email.com',
            'phone' => '+63 917 111 2222',
            'password_hash' => password_hash('password', PASSWORD_DEFAULT),
            'emergency_contact' => 'Pedro Santos - +63 918 222 3333',
            'status' => 'active',
            'join_date' => '2026-02-01',
        ]);

        // Seed Member Memberships
        $membershipModel = new MemberMembershipModel();
        $membershipModel->insertBatch([
            [
                'member_id' => $member1Id,
                'plan_id' => 1,
                'start_date' => '2026-01-14',
                'end_date' => '2026-02-14',
                'renewal_date' => '2026-02-14',
                'auto_renew' => 0,
                'renewal_reminder' => 1,
                'promo_notifications' => 1,
                'status' => 'active',
                'payment_method' => 'GCash',
            ],
            [
                'member_id' => $member2Id,
                'plan_id' => 1,
                'start_date' => '2026-02-01',
                'end_date' => '2026-03-01',
                'renewal_date' => '2026-03-01',
                'auto_renew' => 0,
                'renewal_reminder' => 1,
                'promo_notifications' => 1,
                'status' => 'active',
                'payment_method' => 'Cash',
            ],
        ]);

        // Seed Sample Attendance Records
        $attendanceModel = new AttendanceRecordModel();
        $attendanceModel->insertBatch([
            [
                'member_id' => $member1Id,
                'member_membership_id' => 1,
                'check_in_date' => date('Y-m-d'),
                'check_in_time' => date('H:i'),
                'check_type' => 'member',
                'member_name' => 'Juan Dela Cruz',
                'plan_name' => 'Monthly Unlimited',
            ],
        ]);
    }
}
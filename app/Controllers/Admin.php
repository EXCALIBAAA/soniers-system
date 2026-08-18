<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Admin extends BaseController
{
    public function index(): string
    {
        return view('soniers admin/admin-homepage');
    }

    public function dashboard(): string
    {
        return view('soniers admin/admin-dashboard');
    }

    public function members(): string
    {
        return view('soniers admin/admin-manage-members');
    }

    public function postings(): string
    {
        return view('soniers admin/admin-postings');
    }

    public function membershipHistory(): string
    {
        return view('soniers admin/admin-membership-history');
    }

    public function attendanceHistory(): string
    {
        return view('soniers admin/attendance-history');
    }
}

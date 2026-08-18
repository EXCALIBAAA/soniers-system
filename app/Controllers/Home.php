<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index(): string
    {
        return view('landing');
    }

    public function homepage(): string
    {
        return view('soniers member/homepage');
    }

    public function membershipPlans(): string
    {
        return view('soniers member/membership-plans');
    }

    public function community(): string
    {
        return view('soniers member/community');
    }

    public function profile(): string
    {
        return view('soniers member/profile');
    }

    public function attendanceHistory(): string
    {
        return view('soniers member/attendance-history');
    }

    public function login(): string
    {
        return view('login');
    }

    public function signup(): string
    {
        return view('signup');
    }

    public function signupProcess()
    {
        $fullName = $this->request->getPost('fullName');
        $email = $this->request->getPost('email');
        $phone = $this->request->getPost('phone');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirmPassword');
        $terms = $this->request->getPost('terms');

        $errors = [];

        if (empty($fullName)) {
            $errors[] = 'Full Name is required';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }
        if (empty($phone)) {
            $errors[] = 'Mobile Number is required';
        }
        if (empty($password)) {
            $errors[] = 'Password is required';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match';
        }
        if (empty($terms)) {
            $errors[] = 'You must agree to the terms';
        }

        if (!empty($errors)) {
            return redirect()->back()->with('errors', $errors);
        }

        // TODO: Save to database
        return redirect()->to('/')->with('success', 'Account created successfully!');
    }
}

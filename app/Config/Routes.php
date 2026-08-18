<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

$routes = Services::routes();

// Member Routes
$routes->get('/', 'Home::index');
$routes->get('homepage', 'Home::homepage');
$routes->get('membership-plans', 'Home::membershipPlans');
$routes->get('community', 'Home::community');
$routes->get('profile', 'Home::profile');
$routes->get('attendance-history', 'Home::attendanceHistory');
$routes->get('login', 'Home::login');
$routes->post('login', 'Home::login');
$routes->get('logout', 'Home::index');
$routes->get('signup', 'Home::signup');
$routes->post('signup/process', 'Home::signupProcess');

// Admin Routes
$routes->group('admin', function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('members', 'Admin::members');
    $routes->get('postings', 'Admin::postings');
    $routes->get('membership-history', 'Admin::membershipHistory');
    $routes->get('attendance-history', 'Admin::attendanceHistory');
    $routes->get('login', 'Home::login');
    $routes->post('login', 'Home::login');
});

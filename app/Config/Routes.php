<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public
$routes->get('/', 'Home::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// Authentication
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('auth/forgot-password', 'AuthController::processForgotPassword');
$routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('auth/reset-password', 'AuthController::processResetPassword');

// Customer (authenticated)
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::customer');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/pay', 'PaymentController::pay/$1');
    $routes->get('bookings/(:segment)/payment-status', 'PaymentController::checkStatus/$1');
    $routes->get('bookings/(:segment)/receipt', 'BookingController::receipt/$1');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::pdf/$1');
    $routes->get('profile', 'AuthController::profile');
    $routes->post('profile/password', 'AuthController::changePassword');
});

// Admin / Organizer management
$routes->group('admin', ['filter' => 'role:admin,organizer'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    $routes->get('events', 'EventController::manage');
    $routes->post('events', 'EventController::create');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->post('events/(:num)/delete', 'EventController::delete/$1');

    $routes->get('events/(:num)/officers', 'EventOfficerController::index/$1');
    $routes->post('events/(:num)/officers', 'EventOfficerController::store/$1');
    $routes->post('events/(:num)/officers/(:num)/delete', 'EventOfficerController::delete/$1/$2');

    $routes->get('ticket-categories/(:num)', 'TicketController::index/$1');
    $routes->post('ticket-categories/(:num)', 'TicketController::store/$1');
    $routes->post('ticket-categories/(:num)/delete/(:num)', 'TicketController::delete/$2');

    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('payments', 'PaymentController::index');
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export/(:segment)', 'ReportController::export/$1');
});

// Admin only: user management
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('users', 'UserController::index');
    $routes->post('users', 'UserController::store');
    $routes->post('users/(:num)/update', 'UserController::update/$1');
    $routes->post('users/(:num)/toggle', 'UserController::toggle/$1');
});

// Ticket officer: QR validation
$routes->group('officer', ['filter' => 'role:admin,organizer,officer'], static function ($routes) {
    $routes->get('validation', 'ValidationController::index');
    $routes->post('validation/check', 'ValidationController::check');
});

// Payment webhook (no session, verify signature in controller)
$routes->post('webhooks/payment', 'PaymentController::webhook');
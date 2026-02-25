<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes
$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');
$routes->get('/logout', 'AuthController::logout');

// Image server route
$routes->get('writable/uploads/(.*)', 'Home::serveImage/$1');

// API routes (AJAX Polling)
$routes->group('api', function ($routes) {
    $routes->get('request/(:num)/status', 'ApiController::checkStatus/$1');
    $routes->get('chat/(:num)/new-messages', 'ApiController::getNewMessages/$1');
});

// Customer routes (protected)
$routes->group('customer', ['filter' => 'customer'], function ($routes) {
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update');
    $routes->get('dashboard', 'CustomerController::dashboard');
    $routes->get('services', 'CustomerController::services');
    $routes->get('service/(:num)', 'CustomerController::serviceDetail/$1');

    // New multi-step flow
    $routes->post('request/submit-initial', 'CustomerController::submitInitial');
    $routes->get('request/(:num)/waiting-payment', 'CustomerController::waitingPaymentConfirmation/$1');
    $routes->get('request/(:num)/waiting', 'CustomerController::waitingEstimate/$1');
    $routes->get('request/(:num)/confirm', 'CustomerController::confirmEstimate/$1');
    $routes->post('request/(:num)/approve', 'CustomerController::approveEstimate/$1');
    $routes->post('request/(:num)/cancel', 'CustomerController::cancelRequest/$1');
    $routes->get('request/(:num)/payment', 'CustomerController::selectPayment/$1');
    $routes->get('request/(:num)/payment-page', 'CustomerController::paymentPage/$1');
    $routes->post('request/(:num)/payment', 'CustomerController::submitPayment/$1');
    $routes->get('request/(:num)/upload-docs', 'CustomerController::uploadRemainingDocs/$1');
    $routes->post('request/(:num)/upload-docs', 'CustomerController::submitRemainingDocs/$1');

    // Legacy
    $routes->post('request/submit', 'CustomerController::submitRequest');
    $routes->post('document/upload', 'CustomerController::uploadDocument');
    $routes->get('my-requests', 'CustomerController::myRequests');
    $routes->get('request/(:num)', 'CustomerController::requestDetail/$1');
    $routes->post('request/(:num)/delivery', 'CustomerController::selectDelivery/$1');
    $routes->post('request/(:num)/change-service', 'CustomerController::changeService/$1');
    $routes->get('notifications', 'CustomerController::notifications');
    $routes->get('chat/(:num)', 'CustomerController::chat/$1');
    $routes->post('chat/(:num)/send', 'CustomerController::sendMessage/$1');
});

// Admin routes (protected)
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update');
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('requests', 'AdminController::requests');
    $routes->get('request/(:num)', 'AdminController::requestDetail/$1');
    $routes->post('request/(:num)/status', 'AdminController::updateStatus/$1');

    // New admin actions
    $routes->post('request/(:num)/estimate', 'AdminController::submitEstimate/$1');
    $routes->post('request/(:num)/confirm-payment', 'AdminController::confirmPayment/$1');
    $routes->post('request/(:num)/reject-payment', 'AdminController::rejectPayment/$1');
    $routes->post('request/(:num)/process-status', 'AdminController::updateProcessStatus/$1');

    $routes->get('services', 'AdminController::services');
    $routes->get('service/add', 'AdminController::addService');
    $routes->post('service/add', 'AdminController::saveService');
    $routes->get('service/(:num)/edit', 'AdminController::editService/$1');
    $routes->post('service/(:num)/edit', 'AdminController::updateService/$1');
    $routes->get('service/(:num)/delete', 'AdminController::deleteService/$1');
    $routes->get('customers', 'AdminController::customers');
    $routes->get('notifications', 'AdminController::notifications');
    $routes->get('chat/(:num)', 'AdminController::chat/$1');
    $routes->post('chat/(:num)/send', 'AdminController::sendMessage/$1');

    // Payment settings
    $routes->get('payment-settings', 'AdminController::paymentSettings');
    $routes->post('payment-settings/qris', 'AdminController::saveQris');
    $routes->post('payment-settings/bank/add', 'AdminController::addBankAccount');
    $routes->post('payment-settings/bank/delete/(:num)', 'AdminController::deleteBankAccount/$1');
});

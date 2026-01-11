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

// Customer routes (protected)
$routes->group('customer', ['filter' => 'customer'], function($routes) {
    $routes->get('dashboard', 'CustomerController::dashboard');
    $routes->get('services', 'CustomerController::services');
    $routes->get('service/(:num)', 'CustomerController::serviceDetail/$1');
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
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('requests', 'AdminController::requests');
    $routes->get('request/(:num)', 'AdminController::requestDetail/$1');
    $routes->post('request/(:num)/status', 'AdminController::updateStatus/$1');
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
});

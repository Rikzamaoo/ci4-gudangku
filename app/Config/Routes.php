<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Auth::loginForm');
$routes->get('/login', 'Auth::loginForm');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');

    // Menu yang modulnya BELUM dibuat → sementara diarahkan ke "coming soon"
    $routes->get('/products',   'ComingSoon::index');
    $routes->get('/categories', 'ComingSoon::index');
    $routes->get('/units',      'ComingSoon::index');
    $routes->get('/suppliers',  'ComingSoon::index');
    $routes->get('/stock-in',   'ComingSoon::index');
    $routes->get('/stock-out',  'ComingSoon::index');
    $routes->get('/stock',      'ComingSoon::index');
    $routes->get('/reports',    'ComingSoon::index');

    $routes->group('', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('/users', 'ComingSoon::index');
    });
});
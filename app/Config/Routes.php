<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Auth::loginForm');
$routes->get('/login', 'Auth::loginForm');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');

    // --- MASTER DATA (Admin & Petugas bisa melihat) ---
    $routes->get('/products',   'Products::index'); // <-- Diubah dari ComingSoon
    $routes->get('/categories', 'Categories::index');
    $routes->get('/units',      'Units::index');
    $routes->get('/suppliers',  'Suppliers::index');

    // Menu yang modulnya BELUM dibuat → sementara diarahkan ke "coming soon"
    $routes->get('/stock-in',   'ComingSoon::index');
    $routes->get('/stock-out',  'ComingSoon::index');
    $routes->get('/stock',      'ComingSoon::index');
    $routes->get('/reports',    'ComingSoon::index');

    // --- KHUSUS ADMIN (Tambah, Edit, Hapus) ---
    $routes->group('', ['filter' => 'role:admin'], function ($routes) {
        // User Management (Nanti)
        $routes->get('/users', 'ComingSoon::index');

        // CRUD Kategori
        $routes->get('/categories/new', 'Categories::new');
        $routes->post('/categories/create', 'Categories::create');
        $routes->get('/categories/edit/(:num)', 'Categories::edit/$1');
        $routes->post('/categories/update/(:num)', 'Categories::update/$1');
        $routes->post('/categories/delete/(:num)', 'Categories::delete/$1');

        // CRUD Satuan
        $routes->get('/units/new', 'Units::new');
        $routes->post('/units/create', 'Units::create');
        $routes->get('/units/edit/(:num)', 'Units::edit/$1');
        $routes->post('/units/update/(:num)', 'Units::update/$1');
        $routes->post('/units/delete/(:num)', 'Units::delete/$1');

        // CRUD Supplier
        $routes->get('/suppliers/new', 'Suppliers::new');
        $routes->post('/suppliers/create', 'Suppliers::create');
        $routes->get('/suppliers/edit/(:num)', 'Suppliers::edit/$1');
        $routes->post('/suppliers/update/(:num)', 'Suppliers::update/$1');
        $routes->post('/suppliers/delete/(:num)', 'Suppliers::delete/$1');

        // --- TAMBAHAN BARU: CRUD Produk ---
        $routes->get('/products/new', 'Products::new');
        $routes->post('/products/create', 'Products::create');
        $routes->get('/products/edit/(:num)', 'Products::edit/$1');
        $routes->post('/products/update/(:num)', 'Products::update/$1');
        $routes->post('/products/delete/(:num)', 'Products::delete/$1');
    });
});
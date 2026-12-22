<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Auth::loginForm');
$routes->get('/login', 'Auth::loginForm');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');

    // --- PROFIL PRIBADI (Admin & Petugas) ---
    $routes->get('/profile', 'Profile::index');
    $routes->post('/profile/update', 'Profile::update');

    // --- MASTER DATA (Admin & Petugas bisa melihat) ---
    $routes->get('/products', 'Products::index');
    $routes->get('/products/show/(:num)', 'Products::show/$1');
    $routes->get('/categories', 'Categories::index');
    $routes->get('/units', 'Units::index');
    $routes->get('/suppliers', 'Suppliers::index');

    // --- TRANSAKSI BARANG MASUK & KELUAR (Admin & Petugas: View & Create) ---
    $routes->get('/stock-in', 'StockIn::index');
    $routes->get('/stock-in/new', 'StockIn::new');
    $routes->post('/stock-in/create', 'StockIn::create');
    $routes->get('/stock-in/show/(:num)', 'StockIn::show/$1');

    $routes->get('/stock-out', 'StockOut::index');
    $routes->get('/stock-out/new', 'StockOut::new');
    $routes->post('/stock-out/create', 'StockOut::create');
    $routes->get('/stock-out/show/(:num)', 'StockOut::show/$1');

    // --- MONITORING & RIWAYAT STOK (Admin & Petugas: View) ---
    $routes->get('/stock', 'StockMonitoring::index');
    $routes->get('/stock/history', 'StockMonitoring::history');
    $routes->get('/stock/history/export-csv', 'StockMonitoring::exportHistoryCsv');

    // --- LAPORAN (Admin & Petugas: View, Print, Export) ---
    $routes->get('/reports', 'Reports::index');
    $routes->get('/reports/print', 'Reports::printView');
    $routes->get('/reports/export-pdf', 'Reports::exportPdf');
    $routes->get('/reports/export-excel', 'Reports::exportExcel');

    // --- KHUSUS ADMIN (Manajemen User, CRUD Master, Reversal, Adjustment) ---
    $routes->group('', ['filter' => 'role:admin'], function ($routes) {
        // Manajemen User
        $routes->get('/users', 'Users::index');
        $routes->get('/users/show/(:num)', 'Users::show/$1');
        $routes->get('/users/new', 'Users::new');
        $routes->post('/users/create', 'Users::create');
        $routes->get('/users/edit/(:num)', 'Users::edit/$1');
        $routes->post('/users/update/(:num)', 'Users::update/$1');
        $routes->post('/users/toggle-status/(:num)', 'Users::toggleStatus/$1');
        $routes->post('/users/reset-password/(:num)', 'Users::resetPassword/$1');
        $routes->post('/users/delete/(:num)', 'Users::delete/$1');

        // Reversal Transaksi & Stock Adjustment
        $routes->post('/stock-in/reverse/(:num)', 'StockIn::reverse/$1');
        $routes->post('/stock-out/reverse/(:num)', 'StockOut::reverse/$1');
        $routes->get('/stock/adjustments', 'StockMonitoring::adjustments');
        $routes->post('/stock/adjustments/create', 'StockMonitoring::createAdjustment');

        // CRUD Kategori & Import CSV
        $routes->get('/categories/import', 'Categories::importForm');
        $routes->get('/categories/import/template', 'Categories::importTemplate');
        $routes->post('/categories/import', 'Categories::import');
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

        // CRUD Supplier & Import CSV
        $routes->get('/suppliers/import', 'Suppliers::importForm');
        $routes->get('/suppliers/import/template', 'Suppliers::importTemplate');
        $routes->post('/suppliers/import', 'Suppliers::import');
        $routes->get('/suppliers/new', 'Suppliers::new');
        $routes->post('/suppliers/create', 'Suppliers::create');
        $routes->get('/suppliers/edit/(:num)', 'Suppliers::edit/$1');
        $routes->post('/suppliers/update/(:num)', 'Suppliers::update/$1');
        $routes->post('/suppliers/delete/(:num)', 'Suppliers::delete/$1');

        // CRUD Produk & Import CSV
        $routes->get('/products/import', 'Products::importForm');
        $routes->get('/products/import/template', 'Products::importTemplate');
        $routes->post('/products/import', 'Products::import');
        $routes->get('/products/new', 'Products::new');
        $routes->post('/products/create', 'Products::create');
        $routes->get('/products/edit/(:num)', 'Products::edit/$1');
        $routes->post('/products/update/(:num)', 'Products::update/$1');
        $routes->post('/products/delete/(:num)', 'Products::delete/$1');
    });
});

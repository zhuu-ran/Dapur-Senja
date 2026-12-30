<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Format: $routes->method('url', 'Controller::fungsi')

// Halaman publik
$routes->get('/', 'Home::index');

// Reservasi (form di beranda dikirim dengan method POST)
$routes->get('reservasi', 'Reservasi::index');
$routes->post('reservasi', 'Reservasi::simpan');

// Login admin
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin', ['filter' => 'csrf']); // csrf = cek token form
$routes->get('logout', 'Auth::logout');

// Semua URL /admin/... wajib login (filter 'auth')
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');
    // Route CRUD nanti ditaruh di dalam grup ini agar ikut terlindungi
});

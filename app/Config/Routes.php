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
$routes->post('reservasi', 'Reservasi::simpan', ['filter' => 'csrf']);

// Login admin
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin', ['filter' => 'csrf']); // csrf = cek token form
$routes->get('logout', 'Auth::logout');

// Semua URL /admin/... wajib login ('auth') dan form POST dicek token-nya ('csrf').
// Jangan beri 'filter' per route di grup ini: bisa menimpa filter auth milik grup.
$routes->group('admin', ['filter' => ['auth', 'csrf']], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // CRUD Kategori, Menu, dan Reservasi (pola route-nya sama)
    foreach (['kategori' => 'Admin\Kategori', 'menu' => 'Admin\Menu', 'reservasi' => 'Admin\Reservasi'] as $url => $c) {
        $routes->get($url, "$c::index");
        $routes->get("$url/tambah", "$c::tambah");
        $routes->post("$url/simpan", "$c::simpan");
        $routes->get("$url/edit/(:num)", "$c::edit/$1");
        $routes->post("$url/update/(:num)", "$c::simpan/$1");
        $routes->post("$url/hapus/(:num)", "$c::hapus/$1");
    }

    // Ubah status cepat
    $routes->post('reservasi/status/(:num)', 'Admin\Reservasi::status/$1');
});

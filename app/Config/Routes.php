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

// Semua URL /admin/... wajib login (auth) dan kiriman form dicek tokennya (csrf)
$routes->group('admin', ['filter' => ['auth', 'csrf']], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // CRUD Kategori; (:num) = angka id di URL, diteruskan sebagai $1
    $routes->get('kategori', 'Admin\Kategori::index');
    $routes->get('kategori/baru', 'Admin\Kategori::baru');
    $routes->post('kategori/simpan', 'Admin\Kategori::simpan');
    $routes->get('kategori/edit/(:num)', 'Admin\Kategori::edit/$1');
    $routes->post('kategori/update/(:num)', 'Admin\Kategori::update/$1');
    $routes->post('kategori/hapus/(:num)', 'Admin\Kategori::hapus/$1');

    // CRUD Reservasi
    $routes->get('reservasi', 'Admin\Reservasi::index');
    $routes->get('reservasi/baru', 'Admin\Reservasi::baru');
    $routes->post('reservasi/simpan', 'Admin\Reservasi::simpan');
    $routes->get('reservasi/edit/(:num)', 'Admin\Reservasi::edit/$1');
    $routes->post('reservasi/update/(:num)', 'Admin\Reservasi::update/$1');
    $routes->post('reservasi/status/(:num)', 'Admin\Reservasi::status/$1');
    $routes->post('reservasi/hapus/(:num)', 'Admin\Reservasi::hapus/$1');

    // CRUD Menu
    $routes->get('menu', 'Admin\Menu::index');
    $routes->get('menu/tambah', 'Admin\Menu::tambah');
    $routes->post('menu/simpan', 'Admin\Menu::simpan');
    $routes->get('menu/edit/(:num)', 'Admin\Menu::edit/$1');
    // Simpan edit memakai method simpan() yang sama, id diteruskan sebagai $1
    $routes->post('menu/update/(:num)', 'Admin\Menu::simpan/$1');
    $routes->post('menu/hapus/(:num)', 'Admin\Menu::hapus/$1');
});

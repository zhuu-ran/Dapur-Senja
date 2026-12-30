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
$routes->post('login', 'Auth::proses');

// Kelompok URL /admin/... (filter login dipasang di tahap berikutnya)
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');
});

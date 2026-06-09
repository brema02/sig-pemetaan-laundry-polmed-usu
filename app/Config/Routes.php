<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Pengunjung langsung masuk ke Beranda
$routes->get('/', 'User::index');

// Rute Login Admin
$routes->get('/login', 'Auth::login');
$routes->post('/auth/processLogin', 'Auth::processLogin');
$routes->get('/logout', 'Auth::logout');

// Rute Admin (Tetap Terkunci)
$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/create', 'Admin::create');
$routes->post('/admin/store', 'Admin::store');
$routes->get('/admin/edit/(:num)', 'Admin::edit/$1');
$routes->post('/admin/update/(:num)', 'Admin::update/$1');
$routes->get('/admin/delete/(:num)', 'Admin::delete/$1');

// Rute User (Sekarang Terbuka untuk Publik)
$routes->get('/user', 'User::index');
$routes->get('/user/maps', 'User::maps');
$routes->get('/user/tentang', 'User::tentang');
$routes->get('/user/about', 'User::about');
$routes->get('/user/getDetails/(:num)', 'User::getDetails/$1');
$routes->post('/user/simpanUlasan', 'User::simpanUlasan');
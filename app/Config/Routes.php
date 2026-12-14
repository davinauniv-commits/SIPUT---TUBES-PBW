<?php

use App\Controllers\MahasiswaController;
use App\Controllers\Dashboard;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('katalog', 'Katalog::index');
$routes->get('tentang', 'Tentang::index');
$routes->get('login', 'Login::index');
$routes->post('login/proses', 'Login::proses');
$routes->get('dashboard/admin', 'Dashboard_admin::admin');




$routes->get('logout', 'Login::logout');



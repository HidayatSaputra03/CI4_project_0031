<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Pages::dashboard');
$routes->get('dashboard', 'Pages::dashboard');
$routes->get('profil-mahasiswa', 'Pages::profil');

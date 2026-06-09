<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Futsal::index');
$routes->get('/api/futsal', 'Futsal::api');
$routes->post('api/tambah_ulasan', 'Futsal::tambah_ulasan');
$routes->get('api/list_ulasan/(:num)', 'Futsal::list_ulasan/$1');
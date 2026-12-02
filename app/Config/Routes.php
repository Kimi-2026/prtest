<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('auth/login', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('welcome', 'Auth::welcome');
$routes->get('booking', 'Booking::index');
$routes->post('booking', 'Booking::store');
$routes->get('logout', 'Auth::logout');
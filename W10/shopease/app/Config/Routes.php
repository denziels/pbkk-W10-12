<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Route Halaman Utama (Landing Page)
$routes->get('/', 'HomeController::index');
$routes->get('home', 'HomeController::index');

// Route Latihan Routing: About & Contact
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact/send', 'HomeController::sendContact');

// Route Katalog Sementara (agar navigasi tidak 404 pada tahap MVC)
$routes->get('catalog', 'HomeController::catalog');

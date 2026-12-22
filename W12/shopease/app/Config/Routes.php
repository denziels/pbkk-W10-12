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

// Route Katalog
$routes->get('catalog', 'HomeController::catalog');

// Route Admin CRUD Kategori (W13 / Praktikum 4)
$routes->group('admin', static function ($routes) {
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');
});

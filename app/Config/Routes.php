<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');


// Product Routes
$routes->get('/', 'ProductController::index');

// Cart Routes
$routes->get('cart', 'CartController::index');
$routes->post('cart/add', 'CartController::add');
$routes->post('cart/update', 'CartController::update');
$routes->get('cart/remove/(:num)', 'CartController::remove/$1');

// Login & Registration Routes
$routes->get('login', 'LoginController::index');
$routes->post('login', 'LoginController::authenticate');
$routes->post('login/authenticate', 'LoginController::authenticate');
$routes->get('register', 'LoginController::register');
$routes->post('register', 'LoginController::storeUser');
$routes->get('logout', 'LoginController::logout');


// Wishlist Routes
$routes->group('wishlist', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'WishlistController::index');
    $routes->get('toggle/(:num)', 'WishlistController::toggle/$1');
    $routes->get('move-to-cart/(:num)', 'WishlistController::moveToCart/$1');
});


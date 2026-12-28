<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');


// For the Login Page
$routes->get('/', 'LoginController::index');


// For the Home Page
$routes->get('index', 'HomeController::index');

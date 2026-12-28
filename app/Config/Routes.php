<?php

// use CodeIgniter\Router\RouteCollection;

// /** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');


$routes ->get('/', 'homeController::homepage');

$routes-> get('signup', 'SignupController::signup');
$routes-> post('signup', 'SignupController::details');
$routes ->get('login', 'loginController::login');
$routes-> post('login', 'loginController::checkdata');

$routes->get('dashboard', 'dashController::dashboard');
$routes->get('logout', 'dashController::logout');

$routes->get('products', 'ProductController::products');
$routes->get('orders', 'OrderController::orders');
$routes->get('setting', 'SettingController::setting');
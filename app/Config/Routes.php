<?php

// use CodeIgniter\Router\RouteCollection;

// /** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');


$routes ->get('/', 'HomeController::homepage');

$routes-> get('signup', 'SignupController::signup');
$routes-> post('signup', 'SignupController::details');
$routes ->get('login', 'LoginController::login');
$routes-> post('login', 'LoginController::checkdata');

$routes->get('dashboard', 'DashController::dashboard');
$routes->get('logout', 'DashController::logout');

$routes->get('products', 'ProductController::products');
$routes->post('updateDetails', 'ProductController::updateDetails');
$routes->post('deleteDetails', 'ProductController::deleteDetails');

$routes->get('orders', 'OrderController::orders');
$routes->get('setting', 'SettingController::setting');

$routes->get('adminProduct', 'AdminProductController::adminProduct');
$routes->get('adminOrder', 'AdminOrderController::adminOrder');
$routes->get('adminSetting', 'AdminSettingController::adminSetting');
$routes->get('client' , 'ClientController::clientDetails');
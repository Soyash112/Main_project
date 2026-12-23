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
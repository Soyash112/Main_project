<?php

// use CodeIgniter\Router\RouteCollection;

// /** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');


$routes ->get('/', 'homeController::homepage');
$routes-> get('signup', 'signupController::signupv');
$routes-> post('signup/details', 'signupController::details');
$routes ->get('login', 'loginController::login');
$routes-> get('clientdashboard' , 'dashboardController:: clientdashboard');
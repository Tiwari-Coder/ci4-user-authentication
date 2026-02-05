<?php

use App\Controllers\AuthController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// $routes->setAutoRoute(true);

// 🔹 Your testdb route
$routes->get('/testdb', 'TestDB::index');

// 🔹 Your register routes
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::save');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::loginSave');

//  $routes->get('/dashboard', 'AuthController::dashboard');
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

$routes->get('/logout', 'AuthController::logout');




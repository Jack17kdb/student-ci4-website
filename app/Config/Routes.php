<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\StudentController;
use App\Controllers\AuthController;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->setAutoRoute(false);

$routes->get('/register', 'AuthController::register');
$routes->get('/login', 'AuthController::login');
$routes->post('/register', 'AuthController::registerPost');
$routes->post('/login', 'AuthController::loginPost');
$routes->get('/logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], function($routes){
	$routes->get('/students', 'StudentController::index');
	$routes->get('/students/(:num)', 'StudentController::show/$1');

	$routes->group('', ['filter' => 'admin'], function($routes){
		$routes->get('/students/create', 'StudentController::create');
		$routes->post('/students/store', 'StudentController::store');
		$routes->get('/students/edit/(:num)', 'StudentController::edit/$1');
		$routes->post('/students/update/(:num)', 'StudentController::update/$1');
		$routes->get('/students/delete/(:num)', 'StudentController::delete/$1');
	});
});

<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// -------------------------------------------------------
// Authentication
// -------------------------------------------------------
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::loginPost');
$routes->get('logout', 'AuthController::logout');

// -------------------------------------------------------
// Home / Dashboard
// -------------------------------------------------------
$routes->get('home', 'HomeController::index');

// -------------------------------------------------------
// Subject Management
// -------------------------------------------------------
$routes->get('subjects', 'SubjectController::index');
$routes->get('subjects/create', 'SubjectController::create');
$routes->post('subjects/create', 'SubjectController::store');
$routes->get('subjects/edit/(:num)', 'SubjectController::edit/$1');
$routes->post('subjects/edit/(:num)', 'SubjectController::update/$1');

// -------------------------------------------------------
// Program Management
// -------------------------------------------------------
$routes->get('programs', 'ProgramController::index');
$routes->get('programs/create', 'ProgramController::create');
$routes->post('programs/create', 'ProgramController::store');
$routes->get('programs/edit/(:num)', 'ProgramController::edit/$1');
$routes->post('programs/edit/(:num)', 'ProgramController::update/$1');

// -------------------------------------------------------
// User Management (Admin Only)
// -------------------------------------------------------
$routes->get('users', 'UserController::index');
$routes->get('users/create', 'UserController::create');
$routes->post('users/create', 'UserController::store');
$routes->get('users/edit/(:num)', 'UserController::edit/$1');
$routes->post('users/edit/(:num)', 'UserController::update/$1');

// -------------------------------------------------------
// Password Management
// -------------------------------------------------------
$routes->get('password/change', 'PasswordController::change');
$routes->post('password/change', 'PasswordController::update');

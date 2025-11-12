<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/books', 'Books::index');
$routes->post('books/ajax/list', 'Books::ajaxList');
$routes->get('/books/create', 'Books::create');
$routes->post('/books/store', 'Books::store');
$routes->get('/books/(:num)/edit', 'Books::edit/$1');
$routes->post('/books/(:num)/update', 'Books::update/$1');
$routes->get('/books/(:num)/delete', 'Books::delete/$1'); 
$routes->get('/books/(:num)', 'Books::show/$1');


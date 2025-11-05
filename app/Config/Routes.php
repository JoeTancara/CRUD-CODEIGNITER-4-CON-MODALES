<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('estudiantes', 'Estudiantes::index');
$routes->post('estudiantes/guardar', 'Estudiantes::guardar');

$routes->post('estudiantes/actualizar/(:num)', 'Estudiantes::actualizar/$1');



$routes->get('estudiantes/eliminar/(:num)', 'Estudiantes::eliminar/$1');


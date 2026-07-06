<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Scrap on Wheels — public portal routes

$routes->get('/', 'Portal::index');
$routes->get('services', 'Portal::services');
$routes->get('contact', 'Portal::contact');
$routes->get('privacy-policy', 'Portal::privacy');
$routes->get('terms-and-conditions', 'Portal::terms');

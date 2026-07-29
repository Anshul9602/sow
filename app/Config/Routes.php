<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Scrap on Wheels — public portal routes

$routes->get('/', 'Portal::index');
$routes->get('services', 'Portal::services');
$routes->get('vendors', 'Portal::vendors');
$routes->get('corporate-solutions', 'Portal::corporate');
$routes->get('resources', 'Portal::resources');
$routes->get('rate-card', 'Portal::rateCard');
$routes->get('contact', 'Portal::contact');
$routes->post('contact', 'Portal::contactSubmit');
$routes->get('about-us', 'Portal::about');
$routes->get('privacy-policy', 'Portal::privacy');
$routes->get('terms-and-conditions', 'Portal::terms');
$routes->get('refund-policy', 'Portal::refund');

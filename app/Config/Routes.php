<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// SITE
$routes->get('/', 'Home::index');
$routes->get('/(:segment)', 'Home::board/$1');


// API
$routes->get('api', 'API\APIBoardController::index');
$routes->get('api/getIconsList', 'API\APIBoardController::getIconsList');

// API/Boards
$routes->post('api/createBoard', 'API\APIBoardController::createCardBoard');
$routes->post('api/updateCardBoard', 'API\APIBoardController::updateCardBoard');

// API/Cards
$routes->post('api/updateCardData', 'API\APIBoardController::updateCardData');
$routes->post('api/createCard', 'API\APIBoardController::createCard');
$routes->post('api/deleteCard', 'API\APIBoardController::deleteCard');

// API/Helpers
$routes->post('api/urlParse', 'API\APIBoardController::urlParse');

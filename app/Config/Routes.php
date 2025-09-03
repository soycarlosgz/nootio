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

/*
$routes->get('api', 'APIController::index');
$routes->post('api/updateCardPosition', 'APIController::updateCardPosition');

$routes->post('api/updateCardNoteInfo', 'APIController::updateCardNoteInfo');

$routes->post('api/updateCardBoardInfo', 'APIController::updateCardBoardInfo');
$routes->post('api/updateCardBoardIcon', 'APIController::updateCardBoardIcon');
$routes->post('api/updateBoardTitle', 'APIController::updateBoardTitle');

$routes->post('api/updateCardChecklistInfo', 'APIController::updateCardChecklistInfo');

$routes->post('api/updateLinkInfo', 'APIController::updateLinkInfo');

$routes->post('api/createItem', 'APIController::createItem');
$routes->get('api/deleteItem/(:num)', 'APIController::deleteItem/$1');

$routes->get('api/generateURLHTML', 'APIController::generateURLHTML');
$routes->post('api/uploadFile', 'APIController::uploadFile');
$routes->get('api/getGalleryIcons', 'APIController::getGalleryIcons');
$routes->get('api/updateIconsFromPath', 'APIController::updateIconsFromPath');
*/

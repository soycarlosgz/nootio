<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// LOGIN
$routes->get('login', 'Login::index');

// AUTH
$routes->group('auth', function($routes) {
	$routes->post('googleFrontend', 'Auth::googleFrontend'); // Auth (frontend based)
	$routes->get('logout', 'Auth::logout');
});

// API
$routes->group('api', function($routes) {
	//$routes->get('/', 'API\APIBoardController::index');
	//$routes->get('getIconsList', 'API\APIBoardController::getIconsList');

	// API/Boards
	$routes->post('createBoard', 'API\APIBoardController::createCardBoard');
	$routes->post('updateCardBoard', 'API\APIBoardController::updateCardBoard');

	// API/Cards
	$routes->post('updateCardData', 'API\APIBoardController::updateCardData');
	$routes->post('createCard', 'API\APIBoardController::createCard');
	$routes->post('deleteCard', 'API\APIBoardController::deleteCard');

	// API/Links
	$routes->post('urlParse', 'API\APIBoardController::urlParse');

	// API/USER
	//$routes->post('updateProfileData', 'API\APIBoardController::updateProfileData');
	//$routes->post('updateProfileIcon', 'API\APIBoardController::updateProfileIcon');

});

// HOME
$routes->get('/', 'Home::index');

// PROFILE
$routes->get('/myprofile', 'Profile::index', ['filter' => 'auth']);

// BOARDS !
$routes->group('u', ['filter' => 'auth'], function($routes) {
	$routes->get('(:segment)', 'Dashboard::index/$1');
	$routes->get('(:segment)/(:segment)', 'Dashboard::board/$1/$2');

	// Media
	$routes->get('m/(:segment)/(:segment)', 'Media::serve/$1/$2');
});

// API V1
$routes->group('api/v1', [
	'namespace' => 'App\Controllers\API\V1',
	'filter' => 'auth'
	], function ($routes) {

	$routes->group('cards', function ($routes) {
		//$routes->post('create', 'CardController::createCard');
		//$routes->post('update', 'CardController::updateCardData');
	});

	$routes->group('boards', function ($routes) {
		//$routes->post('update', 'BoardController::updateCardBoard');
	});

	$routes->group('linkcards', function ($routes) {
		//$routes->post('parse', 'LinkCardController::urlParse');
		//$routes->post('extract', 'LinkCardController::extractDataFromPage');
	});

	$routes->group('profile', function ($routes) {
		$routes->post('updateProfile', 'ProfileAPIController::updateProfile');
		$routes->post('updateIcon', 'ProfileAPIController::updateIcon');
	});

	$routes->group('icons', function ($routes) {
		$routes->get('getList', 'IconsAPIController::getList'); // getIconsList
	});

});

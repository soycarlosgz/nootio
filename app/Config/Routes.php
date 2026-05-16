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

	// API/Links
	$routes->post('urlParse', 'API\APIBoardController::urlParse');

});

// HOME
$routes->get('/', 'Home::index');

// PROFILE
$routes->get('/myprofile', 'Profile::index', ['filter' => 'auth']);

// BOARDS !
$routes->group('u', ['filter' => 'auth'], function($routes) {
	$routes->get('(:segment)', 'Dashboard::index/$1');

	// Media
	$routes->get('m/(:segment)/(:segment)', 'Media::serve/$1/$2');
});

// 5c85298a3751
$routes->group('b', ['filter' => 'auth'], function($routes) {
	$routes->get('(:segment)', 'Dashboard::board/$1');
	$routes->get('(:segment)/(:segment)', 'Dashboard::board/$1/$2');
});

// API V1
$routes->group('api/v1', [
	'namespace' => 'App\Controllers\API\V1',
	'filter' => 'auth'
	], function ($routes) {

	$routes->group('cards', function ($routes) {
		$routes->post('create', 'CardAPIController::create');
		$routes->post('update', 'CardAPIController::update');
		$routes->post('delete', 'CardAPIController::delete');
	});

	$routes->group('boards', function ($routes) {
		//$routes->post('something', 'BoardAPIController::something');
	});

	$routes->group('links', function ($routes) {
		$routes->post('parse', 'LinkAPIController::urlParse');
		$routes->post('extract', 'LinkAPIController::extractDataFromPage');
	});

	$routes->group('images', function ($routes) {
		$routes->post('saveImage', 'ImageAPIController::saveImage');
	});

	$routes->group('profile', function ($routes) {
		$routes->post('updateInfo', 'ProfileAPIController::updateInfo');
		$routes->post('updateIcon', 'ProfileAPIController::updateIcon');
	});

	$routes->group('icons', function ($routes) {
		$routes->get('getList', 'IconsAPIController::getList'); // getIconsList
		$routes->get('getList/(:segment)', 'IconsAPIController::getList/$1'); // getIconsList with search
	});

});

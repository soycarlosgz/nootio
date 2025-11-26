<?php

namespace App\Controllers;

use App\Models\UsersModel;
use CodeIgniter\Controller;
use Google\Client;

class Auth extends Controller
{
    private $provider;

    public function __construct()
    {

    	$this->usersModel = new UsersModel();

    	/*
     	Implementation:
     	0.- Install libraries:
      		- composer require google/apiclient:^2.15
    	1.- Go to Google Cloud Console ->
     		https://console.cloud.google.com/auth/clients?authuser=2
      	2.- Create proyect
       		- Comenzar
          		- app = notio, asistencia = soy@carlos..., - usuarios externos
        3.- Crear cliente de OAuth (aparece automaticamente despues del paso anterior en metricas.)
        	- Type: Web application
         	- Origins: http://dev.nootio.com
            - Redirect: https://dev.nootio.com/auth/callback
        4.- Copy from popup the client data:
        	- ID: 33032883220-7v19lp2feg3jdchakd5rj0v49udmkmq4.apps.googleusercontent.com
         	- Secret: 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
          	- Json:
           		{"web":{"client_id":"33032883220-7v19lp2feg3jdchakd5rj0v49udmkmq4.apps.googleusercontent.com","project_id":"nootio-479321","auth_uri":"https://accounts.google.com/o/oauth2/auth","token_uri":"https://oauth2.googleapis.com/token","auth_provider_x509_cert_url":"https://www.googleapis.com/oauth2/v1/certs","client_secret":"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","redirect_uris":["https://dev.nootio.com/auth/callback"],"javascript_origins":["http://dev.nootio.com","https://dev.nootio.com"]}}
        5.- Copy Client ID and SECRET to the root .env

        Final Steps:
        1.- Add routes:
        	a) for backend (redirect-based)
		       	$routes->get('auth/login', 'Auth::login');
		        $routes->get('auth/callback', 'Auth::callback');
			b) for frontend (popup)
				$routes->post('auth/googleFrontend', 'Auth::googleFrontend');
		2.- Test!

     */

    }

    /* FRONT END AUTH
    	- https://dev.lonogame.com/ popup
    */
    public function googleFrontend()
    {
        $data = $this->request->getJSON(); // recibe { token: 'JWT' }

        if (!isset($data->token)) {
            return $this->response->setStatusCode(500)->setJSON(['error' => 'No token provided']);
        }

        $jwt = $data->token;

        // Init Client
        $client = new Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));

        $payload = $client->verifyIdToken($jwt);

        // Validate Token
		try {
			$payload = $client->verifyIdToken($jwt);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON([
				'error' => 'Token verification failed',
				'details' => $e->getMessage(),
			]);
		}

		if (!$payload) {
			return $this->response->setStatusCode(500)->setJSON([
				'error' => 'Invalid token'
			]);
		}

		// Get user data
		// Search for user by google id
		$user = $this->usersModel->getUserByGoogle($payload['sub']);

		// if not found, search an existing one with the same email, and update
		// the google id for it (if aplicable)
		if (!$user) {
			$user = $this->usersModel->getUserByEmail($payload['email']);
			if ($user) {
				$this->usersModel->updateGoogleSub($user->ID, $payload['sub']);
			}
		}

		// If still there is no user found, create it
		if (!$user) {

			// Creates username
			$username = preg_replace('/\s+/', '', strtolower($payload['name'])); // Spaces to _
			$username = preg_replace('/[^a-z0-9_]/', '', $username); // Remove non azAZ_ characters

			$user = $this->usersModel->createUser([
				'username'		=> $username,
				'displaytitle'  => $payload['name'],
				'email'    		=> $payload['email'],
				'google_id'		=> $payload['sub'],
				'level'      	=> 'guest',
				'created_at'	=> date('Y-m-d H:i:s'),
			], true);

			$user = $this->usersModel->getUserByGoogle($payload['sub']);
		}

        // Create session
        session()->set([
        	'ID'  		 => $user->ID,
            'username'  => $user->username,
            'email' => $user->email,
            'public_key' => $user->public_key,
            'logged_in'  => true,
        ]);

        return $this->response->setJSON(
			['success'   => true,
			'email' => $user->email,
			'public_key' => $user->public_key,
			'username'  => $user->username]
        );
    }

    /* Session check */
    public function checkSession()
    {
        $session = session();

        if ($session->get('logged_in')) {
            return $this->response->setJSON([
                'logged_in' => true,
                'user_name' => $session->get('user_name'),
                'user_email' => $session->get('user_email')
            ]);
        }

        return $this->response->setJSON(['logged_in' => false]);
    }

    public function logout()
    {
        $session = session();
        $session->destroy(); // destruye toda la sesión

        // Redirigir al login o a la home
        return $this->response->setJSON(['success' => true]);
    }

}

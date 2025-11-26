<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{

	// Add this file here
	// Register filter on Config/Filters.php
	// Add the filter on Routes.php
	//	-- $aliases : 'auth'=> \App\Filters\AuthFilter::class

    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (!$session->has('ID')) {
            return redirect()->to('/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No necesitamos nada aquí
    }
}

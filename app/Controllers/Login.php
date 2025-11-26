<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\UsersModel;

class Login extends BaseController
{

	protected UsersModel $usersModel;

	public function __construct()
    {

    	$this->usersModel = new UsersModel();
    	//$this->currentUser = 1;

    }

	public function index(): string
	{
		//Data
        $data = [
            "title" => "Nootio | Login",
            "description" => "The home of the Notes",
            "section" => "login", // for assets (css/js)
        ];

        return view("login", $data);
	}

}

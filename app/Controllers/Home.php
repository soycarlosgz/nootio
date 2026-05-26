<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Home extends BaseController
{


	public function __construct()
    {

    }

	public function index()
	{

		//Home disabled
		return redirect()->to('/login');

		//Data
        $data = [
            "title" => "Nootio | Homepage",
            "description" => "The home of the Notes",
            "section" => "home", // for assets (css/js)
        ];

        return view("home", $data);
	}

}

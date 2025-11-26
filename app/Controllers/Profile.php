<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\UsersModel;

class Profile extends BaseController
{

	protected UsersModel $usersModel;

	protected $session;
	protected int $currentUser;

	public function __construct()
    {

    	$this->usersModel = new UsersModel();

     	$this->session = session();
      	$this->currentUser = $this->session->get('ID');

    }

	public function index(): string
	{

		$user = $this->usersModel->getUsers($this->currentUser);

		unset($user->ID);

		//Data
        $data = [
            "title" => "Nootio | Homepage",
            "description" => "The home of the Notes",
            "user"		=> $user,
            "section" => "profile", // for assets (css/js)
        ];

        return view("profile", $data);
	}

}

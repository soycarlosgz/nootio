<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\UsersModel;
use App\Models\IconsModel;

class Profile extends BaseController
{

	protected UsersModel $usersModel;
	protected IconsModel $iconsModel;

	protected $session;
	protected int $currentUser;

	public function __construct()
    {

		$this->session = session();

		$this->usersModel = new UsersModel();
		$this->currentUser = $this->session->get('ID');

		$this->iconsModel = new IconsModel();

    }

	public function index(): string
	{

		// Get user
        $user = $this->usersModel->getUsers($this->currentUser);

		//Data
        $data = [
            "title" => "Nootio | " . $user->username,
            "description" => "My profile",
            "user"		=> $user,
            "section" => "profile", // for assets (css/js)
        ];

        return view("profile", $data);
	}

}

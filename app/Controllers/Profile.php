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
        $user = $this->usersModel->getUser($this->currentUser);
        $arrUser = [
			'ID' => $user->ID,
			'username' => $user->username,
			'displaytitle' => $user->displaytitle,
			'email' => $user->email,
			'level' => $user->level,
			'public_key' => $user->public_key,
			'icon' => [
				'ID' => $user->icon_id,
				'title' => $user->icon_title,
				'filename' => $user->icon_filename,
				'color' => $user->icon_color,
				'bg_color' => $user->icon_bg_color,
			],

        ];

        $arrIcons = $this->iconsModel->getIconsList();

        $arrIconColors = [
        '#cbceb2', 'teal', '#d58558', '#5882f8', '#e1dcc9', '#7cd651', '#ff94df', '#ff8d48', '#ff5757', '#ffd14d', '#777', "#86d8e1", '#51d69f', '#37cb72', '#fff'];

        $arrBackgroundColors = [
        '#cbceb2', 'teal', '#d58558', '#5882f8', '#e1dcc9', '#7cd651', '#ff94df', '#ff8d48', '#ff5757', '#ffd14d', '#777', "#86d8e1", '#51d69f', '#37cb72'];

		//Data
        $data = [
            "title" => "Nootio | " . $user->username,
            "description" => "My profile",
            "user"		=> $arrUser,
            "icons" => $arrIcons,
            "icon_colors" => $arrIconColors,
            "icon_background_colors" => $arrBackgroundColors,
            "section" => "profile", // for assets (css/js)
        ];

        return view("profile", $data);
	}

}

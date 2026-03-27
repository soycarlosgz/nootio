<?php

namespace App\Controllers\API\V1;

use App\Models\UsersModel;

class ProfileAPIController extends BaseAPIController{

	protected UsersModel $usersModel;

	public function __construct()
	{
		parent::__construct();
    }

    function updateProfile(){

		$arrRawData = $this->request->getJSON(true);

		// Validate if its the actual user
		if ($arrRawData['ID'] != $this->currentUser ){
		 	$message = 'You do not have permission to edit the selected user, this will be reported.';
			return $this->respondAPI('Invalid Permission', self::UNAUTHORIZED, $message);
		}

		// Data Validation
		$rules = [
			'displaytitle' => [
				'label' => 'Display Title',
				'rules' => 'required|string|min_length[6]|max_length[30]|strip_tags|regex_match[/^[\p{L}\p{N}\s\.,_]+$/u]'
			],
			'email' => [
				'label' => 'Email',
				'rules' => 'required|valid_email'
			]
		];

		// Validating data
		if (!$this->validate($rules)) {
			$message = $this->validator->getErrors();
			return $this->respondAPI('Validation Error', self::VALIDATION_ERROR, $message);
		}

		// Create data for saving
		$arrData = [
			'ID' => $this->currentUser,
			'displaytitle' => $arrRawData['displaytitle'],
			'email' => $arrRawData['email'],
		];

		// Update
		$this->usersModel->updateUserData($arrData);

		return $this->respondAPI($arrData);
	}

	function updateIcon(){

		$arrRawData = $this->request->getJSON(true);

		// Data Validation
		$rules = [
			'ID' => [
				'label' => 'Icon ID',
				'rules' => 'required|integer|greater_than[0]'
			],
			'color' => [
				'label' => 'Icon Color',
				'rules' => 'required|string|max_length[8]'
			],
			'bg_color' => [
				'label' => 'Icon Background Color',
				'rules' => 'required|string|max_length[8]'
			]
		];

		// Validating icon
		if (!$this->validate($rules)) {
			$message = $this->validator->getErrors();
			return $this->respondAPI('Validation Error', self::VALIDATION_ERROR, $message);
		}

		// Create data for saving
		$arrData = [
			'ID' => $this->currentUser,
			'icon_ID' => $arrRawData['ID'],
			'icon_color' => $arrRawData['color'],
			'icon_bg_color' => $arrRawData['bg_color'],
		];

		// Update
		$this->usersModel->updateUserIcon($arrData);

		return $this->response->setJSON($arrData);
	}

}

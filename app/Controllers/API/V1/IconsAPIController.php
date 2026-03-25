<?php

namespace App\Controllers\API\V1;

use App\Models\IconsModel;

class IconsAPIController extends BaseAPIController{

	protected IconsModel $iconsModel;

	public function __construct()
	{
		$this->iconsModel = new IconsModel();
    }

	public function getList(){

	    $arrIcons = $this->iconsModel->getIconsList();

	    return $this->respondAPI($arrIcons);
	}

}

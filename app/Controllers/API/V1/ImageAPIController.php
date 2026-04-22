<?php

namespace App\Controllers\API\V1;


class ImageAPIController extends BaseAPIController{

	public function __construct()
	{
		parent::__construct();
    }

    /*
    	Main function, proces links exctracting information acording to link type
    */
	function saveImage(){

		$arrData = $this->request->getFile('image');

		$data = ['Recieved in API' => [
			'name' => $arrData->getName(),
			'mimeType' => $arrData->getMimeType(),
			'size' => $arrData->getSize()
		] ];

		/*$data = [
			'url' => $arrData['url'],
			'title' => $arrPageData['title'],
			'description' => $arrPageData['description'],
			'link_type' => $link_type,
			'image' => $arrPageData['image'],
			'showImage' => ($arrPageData['image']) ? true : false,
		];*/

  		return $this->respondAPI($data);
    }

}

<?php

namespace App\Controllers\API\V1;

use App\Models\ImageModel;

class ImageAPIController extends BaseAPIController{

	public function __construct()
	{
		parent::__construct();
    }

    /*
    	Main function, proces links exctracting information acording to link type
    */
	function saveImage(){

		$oFile = $this->request->getFile('image');
		$cardID = $this->request->getPost('cardID');

		// Validates ID
		if (!$cardID || !is_numeric($cardID)) {
			$message = 'Please check that ID parameter is there, and its a valid number';
			return $this->respondAPI('Missing parameters', self::BAD_REQUEST, $message);
		}

		// Validates if we got the file as expected
		if (!$oFile) {
			$message = 'No file uploaded';
			return $this->respondAPI('Missing parameters', self::BAD_REQUEST, $message);
		}
		if (!$oFile->isValid()) {
			return $this->respondAPI('Missing parameters', self::BAD_REQUEST, $oFile->getErrorString());
		}

		// Validates image restrictions
		if (strpos($oFile->getMimeType(), 'image/') !== 0) {
			$message = 'File must be an image';
			return $this->respondAPI('Unallowed file', self::BAD_REQUEST, $message);
		}

		$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
		$ext = strtolower($oFile->getExtension());
		if (!in_array($ext, $allowedExtensions)) {
			$message = 'Unallowed type of file';
			return $this->respondAPI('Unallowed file', self::BAD_REQUEST, $message);
		}

		$maxSize = 5 * 1024 * 1024;
		if ($oFile->getSize() > $maxSize) {
			$message = 'Size execes the allowed size of ' . $maxSize;
			return $this->respondAPI('Unallowed file', self::BAD_REQUEST, $message);
		}

		//Stores image
		$oImage = $this->storeImage($oFile);

		$arrMeta = [
			'width' => $oImage['width'],
			'height' => $oImage['height'],
			'ratio' => $oImage['width'] / $oImage['height'],
		];

		$imageModel = new ImageModel();
		$imageModel->updateImage([
			'cardID' => $cardID,
			'filename' => $oImage['filename'],
			'meta' => json_encode($arrMeta)
		]);

		// Response array
		$data = [
			'filename' => $oImage['filename'],
			'meta' => $arrMeta
		];

  		return $this->respondAPI($data);
    }

    /*
    	Handles saving the image on storage
    */
    private function storeImage($oImage) {

		// Generates filename
		$strFileName = uniqid('image_', true) . '.' . $oImage->getExtension();
		$path = WRITEPATH . 'uploads/images/' . $this->currentUser .  '/';

		// Create directory if not available
		if (!is_dir($path)) {
		    mkdir($path, 0755, true);
		}

		$oImage->move($path, $strFileName);

		[$width, $height] = getimagesize(WRITEPATH . 'uploads/images/' . $this->currentUser . '/' . $strFileName);

		$arrImageData = [
			'filename' => $strFileName,
			'width' => $width,
			'height' => $height,
		];

		return $arrImageData;

	}

}

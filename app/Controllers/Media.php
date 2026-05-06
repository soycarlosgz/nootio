<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\CardsModel;

use CodeIgniter\Exceptions\PageNotFoundException;

class Media extends BaseController
{

	protected CardsModel $cardsModel;

	protected $session;
	protected int $currentUser;

	public function __construct()
    {

		$this->session = session();

		$this->cardsModel = new CardsModel();
		$this->currentUser = $this->session->get('ID');

	}

	// Loads files. Url example:
	// https://dev.nootio.com/m/l/link_69a61c025e6d70.02592661.jpg
	public function serve($strType, $strFilename)
	{

		/*if (!in_array($strType, array_keys($arrPathMap))) {
			throw PageNotFoundException::forPageNotFound("You dont have access to '$strFilename'");
			}*/

		// Path mapping
		$arrPathMap = [
			'i' => 'images',
			'l' => 'links',
			'p' => 'files'
		];

		// Ownership status
		$oOwner = $this->cardsModel->getMediaOwners($strFilename, $arrPathMap[$strType]);

		if(!$oOwner){
			throw PageNotFoundException::forPageNotFound("Image not found: '$strFilename'");
		}

		if($this->currentUser != $oOwner->user_ID){
			throw PageNotFoundException::forPageNotFound("You dont haver permission to view '$strFilename'");
		}

		// Is the path correct?
		if (!in_array($strType, array_keys($arrPathMap))) {
			throw PageNotFoundException::forPageNotFound("Filetype '$strType' not found");
		}

		$strPath = WRITEPATH . 'uploads/' . $arrPathMap[$strType] . '/' . $oOwner->user_ID . '/' .$strFilename;

		// Does file exist?
		if (!is_file($strPath)) {
			throw PageNotFoundException::forPageNotFound("File '$strFilename' not found");
		}

		$strMime = mime_content_type($strPath);

		$allowedMime = [
			'image/jpeg',
			'image/png',
			'image/webp',
			'image/gif',
			'application/pdf'
		];

		// Is the path valid?
		if (!in_array($strMime, $allowedMime)) {
			throw PageNotFoundException::forPageNotFound("Data inside your code is corrupt/invalid.");
		}

		// Headers setup
		$response = $this->response
			->setHeader('Content-Type', $strMime)
			->setHeader('Cache-Control', 'public, max-age=31536000');

		// Files only
		if ($strMime === 'application/pdf') {
			$response->setHeader(
				'Content-Disposition',
				'inline; filename="' . $strFilename . '"'
			);
		}
		return $response->setBody(file_get_contents($strPath));

	}

}

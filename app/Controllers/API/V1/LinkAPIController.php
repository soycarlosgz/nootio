<?php

namespace App\Controllers\API\V1;

use DOMDocument;
use DOMXPath;

class LinkAPIController extends BaseAPIController{

	public function __construct()
	{
		parent::__construct();
    }

    /*
    	Main function, proces links exctracting information acording to link type
    */
    function urlParse(){

   		$arrData = $this->request->getJSON(true);
		$strURL = $arrData['url'];

		// Check embed type
		$isYoutube = (preg_match('/youtube\.com\/watch/m', $strURL, $matches)) ? true : false;
		$isArtstation = (preg_match('#artstation\.com/(?:artwork|projects)/([A-Za-z0-9]+)#', $strURL, $matches)) ? true : false;

        // Extract data from page
        $link_type = '0';
		if ($isArtstation) {
			$arrPageData = $this->extractDataFromArtstation($strURL);
		}else{
          	$arrPageData = $this->extractDataFromPage($strURL);
			$link_type = $isYoutube ? '1' : $link_type;
		}

		$data = [
			'url' => $arrData['url'],
			'title' => $arrPageData['title'],
			'description' => $arrPageData['description'],
			'link_type' => $link_type,
			'image' => $arrPageData['image'],
			'showImage' => ($arrPageData['image']) ? true : false,
		];

  		return $this->respondAPI($data);
    }

    /*
	* Extracts page info for the links
	* Title, image, & description
	* @param $strUrl String
	* @return array
	*/
    function extractDataFromPage(string $strURL){

   		$strPage = $this->curlPage($strURL);

		libxml_use_internal_errors(true);
		$dom = new DOMDocument();
		$dom->loadHTML($strPage);
		$xpath = new DOMXPath($dom);

		$getMeta = function($property) use ($xpath) {
			$nodes = $xpath->query("//meta[@property='$property' or @name='$property']");
			return $nodes->length ? $nodes->item(0)->getAttribute("content") : null;
		};

		$strTitle = $getMeta("og:title") ?? $getMeta("title");
		$strDescription = $getMeta("og:description") ?? $getMeta("description");
		$strImage = $this->extractImageFromLink($getMeta("og:image"));

		if (!$strTitle) {
			$titles = $dom->getElementsByTagName("title");
			if ($titles->length) {
				$strTitle = $titles->item(0)->nodeValue;
			}
		}

		return [
			'title' => $strTitle,
			'description' => $strDescription,
			'image' => $strImage
		];
    }

    /*
	* Extracts page info for the links (artstation specific case)
	* Title, image, & description
	* @param $strUrl String
	* @return array
	*/
    private function extractDataFromArtstation(string $strURL){

   		// Extract art id
		preg_match('#artstation\.com/(?:artwork|projects)/([A-Za-z0-9]+)#', $strURL, $m);
		$id = $m[1];

		$apiUrl = "https://www.artstation.com/projects/$id.json";
		$json = $this->curlPage($apiUrl);

		if (!$json) {
	        return ['error' => "page $apiUrl not found"];
	    }

		$data = json_decode($json, true);

		return [
			'title' => $data['title'],
			'description' => strip_tags($data['description']),
			'image' => $strImage = $this->extractImageFromLink($data['cover_url']),
			'type' => 'artstation'
		];
    }

    /*
    	Downloads and saves locally the
     	image from link if avaiable.
    */
    private function extractImageFromLink(string $strImage){

		// exit if empty
		if(empty($strImage)){ return null; }

		$imageContent = @file_get_contents($strImage);

		// Exit if no content
		if ($imageContent === false) { return null; }

		// Validations
		$strFileInfo = new \finfo(FILEINFO_MIME_TYPE);
		$strFileMimeType = $strFileInfo->buffer($imageContent);

		$allowedFormats = [
			'image/jpeg' => 'jpg',
			'image/png'  => 'png',
			'image/webp' => 'webp',
			'image/gif'  => 'gif'
		];

		// Exit if not allowed type
		if (!isset($allowedFormats[$strFileMimeType])) { return null; }

		// Generates filename
		$fileName = uniqid('link_', true) . '.' . $allowedFormats[$strFileMimeType];
		$path = WRITEPATH . 'uploads/links/' . $this->currentUser .  '/';

		// Create directory if not available
		if (!is_dir($path)) {
		    mkdir($path, 0755, true);
		}

		file_put_contents($path . $fileName, $imageContent);

		return $fileName;

	}

	/*
	* Curls page for the links
	*
	* @param $strUrl String
	* @return string (page)
	*/
	private function curlPage($strUrl) : string
	{

		$curlOptions = [
			'headers' => [
				'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
				'Accept'          => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
				'Accept-Language' => 'en-US,en;q=0.5',
				'Referer'         => 'https://www.google.com/',   // Important to skip 403
			],
			'allow_redirects' => true,
			'verify'          => false,
			'timeout'         => 10,
		];

		$client = \Config\Services::curlrequest();
		$oPage = $client->request('GET', $strUrl, $curlOptions);

		return $oPage->getBody();
	}

}

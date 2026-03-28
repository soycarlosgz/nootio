<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;

use App\Models\UsersModel;
use App\Models\IconsModel;
use App\Libraries\CardLibrary;

use DOMDocument;
use DOMXPath;

class APIBoardController extends BaseController
{

	#https://codeigniter4.github.io/CodeIgniter4/libraries/validation.html#rules-for-general-use
	use ResponseTrait;

	protected $session;

    protected UsersModel $usersModel;
    protected IconsModel $iconsModel;

    protected int $currentUser;

    public function __construct()
    {

        $this->session = session();
        $this->currentUser = $this->session->get('ID');

        $this->usersModel = new UsersModel();

        $this->iconsModel = new IconsModel();
    }

    public function index()
    {
        /* Filter to remove debug toolbar:
        https://codeigniter4.github.io/CodeIgniter4/incoming/filters.html?highlight=filters

            1.- Change $globals toolbar to:
                'toolbar' => ['except' => ['api', 'api/', 'api/*']],
            2.- Be sure that the method is not returning anhithing after ():
                public function index()
            3.- All methods must end on:
                $this->response->setJSON($json);
        */

        $json = $this->generateResponse('Test Endpoint is working');
        return $this->response->setJSON($json);

    }


    /* =========================
			LINK STUFF
	========================== */

    /*
    * Endpoint to return information of an URL
    * for the link card
    * @return string (json)
    */
	public function urlParse(){

		// https://www.youtube.com/watch?v=FdL2GorGdKc youtube
		// https://www.artstation.com/artwork/YeG4ad artstation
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

		$json = $this->generateResponse($data);
		return $this->response->setJSON($json);

	}

	/*
	* Extracts page info for the links (artstation specific case)
	* Title, image, & description
	* @param $strUrl String
	* @return array
	*/
	private function extractDataFromArtstation(string $strURL) {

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
	* Extracts page info for the links
	* Title, image, & description
	* @param $strUrl String
	* @return array
	*/
	private function extractDataFromPage(string $strURL) : array
	{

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

	public function extractImageFromLink(string $strImage){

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
		$path = WRITEPATH . 'uploads/links/';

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

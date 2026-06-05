<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\UsersModel;
use App\Models\CardsModel;
use App\Libraries\CardLibrary;

class Dashboard extends BaseController
{

    protected UsersModel $usersModel;

	protected $session;
    protected int $currentUser;

    public function __construct()
    {

    	// Verify session done automatically via filters on routes
    	$this->session = session();

    	$this->usersModel = new UsersModel();
    	$this->currentUser = $this->session->get('ID');

    }

    public function index(): string
    {
        // Get user
        $user = $this->usersModel->getUser($this->currentUser);

        // Board
        $boardsModel = CardLibrary::getCardModelByKey('board');
        $arrRawBoardData = $boardsModel->getBaseBoardsByUserID($user->ID);
		$arrBoardData = [];
		foreach($arrRawBoardData as $oBoard){
			$oNewBoard = new \stdClass();
			$oNewIcon = new \stdClass();

			$oNewIcon->ID = $oBoard->icon_ID;
			$oNewIcon->filename = $oBoard->icon_filename;

			$oNewBoard->ID = $oBoard->ID;
			$oNewBoard->title = $oBoard->title;
			$oNewBoard->color = $oBoard->color;
			$oNewBoard->public_key = $oBoard->public_key;
			$oNewBoard->guid = $oBoard->guid;
			$oNewBoard->icon = $oNewIcon;

			$arrBoardData[] = $oNewBoard;
		}

		//var_dump($arrRawBoardData); die();

        // Current Board
        $currentBoardData = [
            'ID' => 0,
            'title' => '<i class="fa-solid fa-house"></i>',
            'Tree' => $this->generateBreadcrumbTree('home')
        ];


        // Note Colors
        $noteColors = $this->getColorsList();

        //Data
        $data = [
			"boards" => $arrBoardData,
			"title" => "Nootio | Home",
			"description" => "The home of the Notes",
			"section" => "dashboard", // for assets (css/js)
			"noteColors" => $noteColors,
			"session" => [
				"username" => $user->username,
				"display" => $user->displaytitle,
				"user_icon" => [
					"ID" => $user->icon_id,
					"filename" => $user->icon_filename,
					"title" => $user->icon_title,
					'color' => $user->icon_color,
					'bg_color' => $user->icon_bg_color,
				],
				"level_icon" => $this->getLevelIcon($user),
				"level" => $user->level
            ],
            'currentBoardData' => $currentBoardData
        ];

        return view("dashboard", $data);
    }

    public function board(string $strBoardKey = "0", string $strBoardGUID = "")
    {

        // Get user
        $user = $this->usersModel->getUser($this->currentUser);

        $boardsModel = CardLibrary::getCardModelByKey('board');
        $arrCurrentBoard = $boardsModel->getBoardByPublicKey($strBoardKey);

        // If not found redirect to Dashboard
		if ($arrCurrentBoard == null) {
			return redirect()->to(
				site_url()
			);
		}

		// Redirect to canonical slug if its empty
		if ($strBoardGUID == ''){
			return redirect()->to(
				site_url('b/' . $arrCurrentBoard->public_key . '/' . $arrCurrentBoard->guid)
			);
		}

        // Current Board
        $currentBoardData = [
            'ID' => $arrCurrentBoard->ID,
            'title' => $arrCurrentBoard->title,
            'color' => $arrCurrentBoard->color,
            'guid' => $arrCurrentBoard->guid,
            'icon' => json_encode([
            	'ID' => $arrCurrentBoard->icon_ID,
             	'filename' => $arrCurrentBoard->filename
              	]),
            'Tree' => $this->generateBreadcrumbTree($arrCurrentBoard)
        ];

        // Editables
		$noteColors = $this->getColorsList();

		// Get Cards
		$arrCards = $this->getBoardChildren($arrCurrentBoard->ID);
		$arrCards = $this->processCardList($arrCards);

		$arrToolbox = CardLibrary::getPublicListGrouped();

        //Data
        $data = [
            "boards" => [],
            "title" => "Nootio | " . $currentBoardData['title'],
            "description" => "The home of the Notes",
            "section" => "board",
            "noteColors" => $noteColors,
            "toolbox" => $arrToolbox,
            "session" => [
				"username" => $user->username,
				"display" => $user->displaytitle,
				"user_icon" => [
					"ID" => $user->icon_id,
					"filename" => $user->icon_filename,
					"title" => $user->icon_title,
					'color' => $user->icon_color,
					'bg_color' => $user->icon_bg_color,
				],
				"level_icon" => $this->getLevelIcon($user),
				"level" => $user->level
            ],
            "currentBoardData" => $currentBoardData,
            "cardList" => $arrCards
        ];

        return view("board", $data);
    }

	/*
	*	Breadcrumb generation
	*	@param $arrCurrentBoard
	*/
	private function generateBreadcrumbTree($arrCurrentBoard): Array
	{

		$arrBreadcrumbs = [];
		$strUserKey = 'u/' . $this->session->get('public_key');

		// If its home, return empty
		if($arrCurrentBoard == 'home'){
			return $arrBreadcrumbs;
		}

		//$cardsModel = new CardsModel();
		$boardsModel = CardLibrary::getCardModelByKey('board');

		//getBoardInfoByID
		//Ads Parent info Iteratevly
		$parentID = $arrCurrentBoard->parent_ID;
		while($parentID != 0){
			$arrParentInfo = $boardsModel->getBoardInfoByID($parentID);
			array_unshift($arrBreadcrumbs, [
				'guid' => '/b/' . $arrParentInfo->public_key,
				'title' => $arrParentInfo->title
			]);
			$parentID = $arrParentInfo->parent_ID;
		}

		// Add home by default, array_unshift to prepend it.
		array_unshift($arrBreadcrumbs, [
			'guid' => str_replace('index.php', '', site_url()) . $strUserKey,
			'title' => '<i class="fa-solid fa-house"></i>'
		]);

		// We have to reverse it becouse we added everything at the end.

		return $arrBreadcrumbs;

	}

	// Process Card List to add extra parameters
	private function processCardList($arrRawCards)
	{

		$arrCards = [];
		foreach ($arrRawCards as $oCard) {
			$oNewCard = new \stdClass();

			$oNewCard = clone $oCard;

			// Add custom info here;
			// NewCard->SOMETHING = VAR

			$arrCards[] = $oNewCard;
		}

		return $arrCards;
	}

	/*
	*	Returns the array for avaiable colors to customize items
	*/
	private function getColorsList() : Array
	{
		$noteColors = [
            'default' => 'teal',
            'list' => [
            '#cbceb2', 'teal', '#d58558', '#5882f8', '#e1dcc9', '#7cd651', '#ff94df', '#ff8d48', '#ff5757', '#ffd14d', '#777', "#86d8e1", '#51d69f', '#37cb72'],
            'boards' => [
            	"#4ecdcd", "#ff8585", "#bababa", "#90adff", "#ffc1ec", "#aad5a8", "#faaa7d", "#c5c1ab"
            ],
            'headings' => ['teal', '#ff5757', '#b92a2a', '#8d46c2', '#438f2e', '#6c6843', '#d58558', '#333', '#777', '#5882f8'],
            'boards' => [
            	"#4ecdcd", "#ff8585", "#bababa", "#90adff", "#ffc1ec", "#aad5a8", "#faaa7d", "#c5c1ab"
            ],
        ];

		return $noteColors;
	}

	private function getBoardChildren( $ID ){

		$boardModel = CardLibrary::getCardModelByKey('board');
		$arrChildrenBoards = $boardModel->getBoardChildrenCards( $ID );

		return $arrChildrenBoards;
	}

	// Generates the user permissions icon
	private function getLevelIcon($user){

		if ($user->level == 'god'){
			$usrIcon = [
				"ID" => 1,
				"filename" => 'shield',
				"title" => $user->level,
				'color' => 'gold',
				'bg_color' => 'white',
			];
		}else{
			$usrIcon = [
				"ID" => 1,
				"filename" => 'sword',
				"title" => $user->level,
				'color' => 'grey',
				'bg_color' => 'white',
			];
		}

		return $usrIcon;
	}

}

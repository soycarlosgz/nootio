<?php

namespace App\Controllers;

use App\Models\UsersModel;
use App\Models\CardsModel;
use App\Models\BoardsModel;
use App\Models\IconsModel;

class Home extends BaseController
{
    protected UsersModel $usersModel;
    protected CardsModel $cardsModel;
    protected BoardsModel $boardsModel;
    protected IconsModel $iconsModel;

    protected int $currentUser;

    public function __construct()
    {
    	$this->currentUser = 1;

        $this->usersModel = new UsersModel();
        $this->cardsModel = new CardsModel();
        $this->boardsModel = new BoardsModel();
        $this->iconsModel = new IconsModel();
    }

    public function index(): string
    {
        // Get user
        $user = $this->usersModel->getUsers($this->currentUser);

        // Board
        $arrRawBoardData = $this->boardsModel->getBaseBoardsByUserID($user->ID);
		$arrBoardData = [];
		foreach($arrRawBoardData as $oBoard){
			$oNewBoard = new \stdClass();
			$oNewIcon = new \stdClass();

			$oNewIcon->ID = $oBoard->icon_ID;
			$oNewIcon->filename = $oBoard->icon_filename;

			$oNewBoard->ID = $oBoard->ID;
			$oNewBoard->content = $oBoard->content;
			$oNewBoard->color = $oBoard->color;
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
            ],
            'currentBoardData' => $currentBoardData
        ];

        return view("home", $data);
    }

    public function board(string $strBoard = "0")
    {

        // Get user
        $user = $this->usersModel->getUsers($this->currentUser);

        $arrCurrentBoard = $this->cardsModel->getBoardByGUID($strBoard);

        // If not found redirect to Dashboard
		if ($arrCurrentBoard == null) {
			return redirect()->to(site_url());
		}

        // Current Board
        $currentBoardData = [
            'ID' => $arrCurrentBoard->ID,
            'title' => $arrCurrentBoard->content,
            'Tree' => $this->generateBreadcrumbTree($arrCurrentBoard)
        ];

        // Editables
		$noteColors = $this->getColorsList();

		// Get Cards
		$arrCards = $this->cardsModel->getCardsOfParent($arrCurrentBoard->ID);
		$arrCards = $this->processCardList($arrCards);

        //Data
        $data = [
            "boards" => [],
            "title" => "Nootio | " . $currentBoardData['title'],
            "description" => "The home of the Notes",
            "section" => "board",
            "noteColors" => $noteColors,
            "session" => [
                "username" => $user->username,
                "display" => $user->displaytitle,
            ],
            "currentBoardData" => $currentBoardData,
            "cardList" => $arrCards
        ];

        return view("board", $data);
    }

    /*
	*	Returns the array for avaiable colors to customize items
	*/
	private function getColorsList() : Array
	{
		$noteColors = [
            'default' => 'teal',
            'list' => [
            '#cbceb2', 'teal', '#d58558', '#5882f8', '#e1dcc9', '#7cd651', '#ff94df', '#ff8d48', '#ff5757', '#ffd14d', '#777', "#86d8e1", '#51d69f', '#37cb72']
        ];

		return $noteColors;
	}

	/*
	*	Breadcrumb generation
	*	@param $arrCurrentBoard
	*/
	private function generateBreadcrumbTree($arrCurrentBoard): Array
	{

		$arrBreadcrumbs = [];

		// If its home, return empty
		if($arrCurrentBoard == 'home'){
			return $arrBreadcrumbs;
		}

		//Ads Parent info Iteratevly
		$parentID = $arrCurrentBoard->parent_ID;
		while($parentID != 0){
			$arrParentInfo = $this->cardsModel->getBoardInfoByID($parentID);
			array_unshift($arrBreadcrumbs, ['guid' => $arrParentInfo->guid, 'title' => $arrParentInfo->content]);
			$parentID = $arrParentInfo->parent_ID;
		}

		// Add home by default, array_unshift to prepend it.
		array_unshift($arrBreadcrumbs, ['guid' => str_replace('index.php', '', site_url()), 'title' => '<i class="fa-solid fa-house"></i>']);

		// We have to reverse it becouse we added everything at the end.

		return $arrBreadcrumbs;

	}

	private function processCardList($arrRawCards)
	{

		$arrCards = [];
		foreach ($arrRawCards as $oCard) {
			$oNewCard = new \stdClass();
			$oNewIcon = new \stdClass();

			$oNewCard->id = $oCard->ID;
			$oNewCard->content = $oCard->content;
			$oNewCard->top = $oCard->position_top;
			$oNewCard->left = $oCard->position_left;
			$oNewCard->parent = $oCard->parent_id;
			$oNewCard->color = $oCard->color;

			$oNewCard->type = $oCard->type;

			$oNewCard->class = [];

			$arrCards[] = $oNewCard;
		}

		return $arrCards;
	}

	private function typeNameConverter($type, $covertTo = 'name'){

		$arrTypes = [
			'board',
			'note,'
		];

		if($covertTo === 'name'){
			return $arrTypes[$type];
		}else{
			return array_search($type, $arrTypes); 
		}

	}

}

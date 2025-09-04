<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;

use App\Models\UsersModel;

use App\Models\CardsModel;
use App\Models\BoardsModel;
use App\Models\NotesModel;
use App\Models\ChecklistModel;

use App\Models\IconsModel;

class APIBoardController extends BaseController
{

    protected UsersModel $usersModel;

    protected CardsModel $cardsModel;
    protected BoardsModel $boardsModel;
    protected NotesModel $notesModel;
    protected ChecklistModel $checklistModel;

    protected IconsModel $iconsModel;

    protected int $currentUser;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
        $this->currentUser = 1;

        $this->cardsModel = new CardsModel();
        $this->boardsModel = new BoardsModel();
        $this->notesModel = new NotesModel();
        $this->checklistModel = new ChecklistModel();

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

    /*
    	BOARDS
    */

	public function updateCardBoard()
	{
		$arrData = $this->request->getJSON(true);

		$data = [
			'ID' => $arrData['ID'],
            'content' => $arrData['title'],
            'color' => $arrData['color'],
            'guid' => $this->generateGUID($arrData['title']),
            'icon_ID' => $arrData['icon_id']
        ];

		$arrBoardData = $this->cardsModel->getBoardInfoByID($arrData['ID']);
        $arrBoardOwners = explode(',', $arrBoardData->owners);

        if(in_array($this->currentUser, $arrBoardOwners)){
            $this->boardsModel->updateBoardData($data);
            $json = $this->generateResponse(['response' => 'OK', 'guid' => $data['guid']]);
        }else{
            $json = $this->generateResponse(['response' => 'Nope', 'message' => 'Unallowed, Not owner of Board']);
        }

        return $this->response->setJSON($json);
	}

    public function deleteCard(){

		$arrData = $this->request->getJSON(true);

        $arrCardData = $this->cardsModel->getCardInfoByID($arrData['ID']);

        // NEEDS SECURITY
        $canDelete = true;

        // Target model
        $cModels = [
            $this->boardsModel,     // type = 0
            $this->notesModel,      // type = 1
            $this->checklistModel,  // type = 2
        ];

        if($canDelete){
            $cModels[$arrCardData->type]->deleteCard($arrCardData->ID);
            $json = $this->generateResponse('Yep, si puedes compa');
        }else{
            $json = $this->generateResponse('Unallowed, Not owner of Board');
        }

        return $this->response->setJSON($json);

    }

    public function getIconsList(){

        $arrIcons = $this->iconsModel->getIconsList();

        $json = $this->generateResponse($arrIcons);

        return $this->response->setJSON($json);
    }

    /*
    	CARDS
    */

	public function createCard()
	{
		$arrData = $this->request->getJSON(true);

        // Validation
        if(!isset($arrData['type']) && !is_numeric($arrData['type'])){
            $response = ['message' => 'Please check that type parameter is there, and its a valid number'];
            return $this->response->setJSON($this->generateResponse($response));
        }

        $data = [
            'owner_ID' => $this->currentUser,
            'type' => $arrData['type'],
            'content' => $arrData['content'],
            'parent_ID' => $arrData['parent_ID'],
        ];

        // BOARDS
        if($arrData['type'] == 0){

            $data['guid'] = $this->generateGUID($arrData['content']);
            $data['icon_ID'] = $arrData['icon_ID'];
            $data['color'] = $arrData['color'];

            $numID = $this->boardsModel->createCard($data);
            $response = ['ID' => $numID, 'guid' => $data['guid'] ];

        // NOTES
        }elseif($arrData['type'] == 1){

            $data['color'] = $arrData['color'];

            $numID = $this->notesModel->createCard($data);
            $response = ['ID' => $numID ];

        // CHECKLIST
        }elseif($arrData['type'] == 2){
            $numID = $this->checklistModel->createCard($data);
            $response = ['ID' => $numID ];
        }

        $json = $this->generateResponse($response);
        return $this->response->setJSON($json);

	}

    public function updateCardData(){

   		$arrData = $this->request->getJSON(true);

        // Validation
        if(!isset($arrData['ID']) || !is_numeric($arrData['ID'])){
            $response = ['message' => 'Please check that ID parameter is there, and its a valid number'];
            return $this->response->setJSON($this->generateResponse($response));
        }

        if(!isset($arrData['type']) || !is_numeric($arrData['type'])){
            $response = ['message' => 'Please check that type parameter is there, and its a valid number'];
            return $this->response->setJSON($this->generateResponse($response));
        }

		$data = [
			'ID' => $arrData['ID'],
			'content' => $arrData['content'],
			'position_top' => $arrData['position_top'],
			'position_left' => $arrData['position_left'],
		];        

        // BOARDS
        if($arrData['type'] == 0){

            $data['icon_ID'] = $arrData['icon_ID'];
            $data['color'] = $arrData['color'];

            $numID = $this->boardsModel->updateCardData($data);

        // NOTES 
        }elseif($arrData['type'] == 1){
            
            $data['color'] = $arrData['color'];

            $this->notesModel->updateCardData($data);
        }

        // CHECKLIST
        elseif($arrData['type'] == 2){

            $this->checklistModel->updateCardData($data);
        }

		$json = $this->generateResponse('Done!');

		return $this->response->setJSON($json);

	}

    /*
    	HELPERS
     */
    private function generateResponse($data){

        $json =
        [
            'status' => '200',
            'message' => 'ok',
            'data' => $data
        ];

        return $json;
    }

    private function generateGUID(String $string){

        // Replaceto -
        $slug = preg_replace('/[^a-zA-Z0-9]/u', '-', $string);

        // Trim clusters of -
        $slug = preg_replace('/-+/', '-', $slug);

        // Clean ends
        $slug = trim($slug, '-');

        return strtolower($slug);
    }

}

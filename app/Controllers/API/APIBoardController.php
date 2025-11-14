<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;

use App\Models\UsersModel;
use App\Models\IconsModel;
use App\Libraries\CardLibrary;

class APIBoardController extends BaseController
{

    protected UsersModel $usersModel;
    protected IconsModel $iconsModel;

    protected int $currentUser;

    public function __construct()
    {

        $this->usersModel = new UsersModel();
        $this->currentUser = 1;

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



    public function getIconsList(){

        $arrIcons = $this->iconsModel->getIconsList();

        $json = $this->generateResponse($arrIcons);

        return $this->response->setJSON($json);
    }

    /*
    	CARD CRUD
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
            'parent_ID' => $arrData['parent_ID'],
        ];

        $data['content'] = (isset($arrData['content'])) ? $arrData['content'] : '';

        // Special property for: Board, Note
        if(isset($arrData['color']) && !empty($arrData['color'])){
            $data['color'] = $arrData['color'];
        }

        // Special property for: Board
        if(isset($arrData['icon_ID']) && !empty($arrData['icon_ID'])){
            $data['icon_ID'] = $arrData['icon_ID'];
        }

        // Special property for: Board
        if($arrData['type'] == 1){
            $data['guid'] = $this->generateGUID($arrData['content']);
        }

        // Get model
        $model = CardLibrary::getCardModelByID($arrData['type']);

        // Save
        $data['ID'] = $model->createCard($data);
        $response = $data;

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
			'position_top' => $arrData['position_top'],
			'position_left' => $arrData['position_left'],
		];

		// Special property for: Checklist
        if(isset($arrData['checklist']) && !empty($arrData['checklist'])){
            $data['checklist'] = $arrData['checklist'];
        }

        // Special property for: Board, Note, Color
        if(isset($arrData['content']) && !empty($arrData['content'])){
            $data['content'] = $arrData['content'];
        }

        // Special property for: Board, Note
        if(isset($arrData['color']) && !empty($arrData['color'])){
            $data['color'] = $arrData['color'];
        }

        // Special property for: Board
        if(isset($arrData['icon_ID']) && !empty($arrData['icon_ID'])){
            $data['icon_ID'] = $arrData['icon_ID'];
        }

        // Get model
        $model = CardLibrary::getCardModelByID($arrData['type']);
        $model->updateCardData($data);

		$json = $this->generateResponse('Done!');
        return $this->response->setJSON($json);

	}

    public function deleteCard(){

        $arrData = $this->request->getJSON(true);

        $cardsModel = CardLibrary::getBaseCardModel();
        $arrCardData = $cardsModel->getCardInfoByID($arrData['ID']);

        // NEEDS SECURITY
        $canDelete = true;

        if($canDelete){

            $model = CardLibrary::getCardModelByID($arrCardData->type);
            $model->deleteCard($arrCardData->ID);

            $json = $this->generateResponse('Yep, si puedes compa');

        }else{
            $json = $this->generateResponse('Unallowed, Not owner of Board');
        }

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

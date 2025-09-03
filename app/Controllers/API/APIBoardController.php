<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use App\Models\CardsModel;
use App\Models\BoardsModel;
use App\Models\IconsModel;

class APIBoardController extends BaseController
{

    protected UsersModel $usersModel;
    protected CardsModel $cardsModel;
    protected BoardsModel $boardsModel;
    protected IconsModel $iconsModel;

    protected int $currentUser;

    public function __construct()
    {
        $this->currentUser = 1;

        $this->cardsModel = new CardsModel();
        $this->boardsModel = new BoardsModel();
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
            $this->boardsModel, // type = 0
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

        $data = [
            'owner_ID' => $this->currentUser,
            'type' => $arrData['type'],
            'content' => $arrData['content'],
            'parent_ID' => $arrData['parent_ID'],
        ];

        // BOARDS
        if($arrData['type'] == 0){

            $data['guid'] = $this->generateGUID($arrData['content']);
            $data['icon_ID'] = $arrData['icon_id'];
            $data['color'] = $arrData['color'];

            $numID = $this->boardsModel->createCard($data);
            $response = ['id' => $numID, 'guid' => $data['guid'] ];

        }else{

            $numID = $this->cardsModel->createCard($data);
            $response = ['id' => $numID ];

        }

        $json = $this->generateResponse($response);
        return $this->response->setJSON($json);

	}

    public function updateCardData(){

   		$arrData = $this->request->getJSON(true);

		$data = [
			'ID' => $arrData['ID'],
			'content' => $arrData['content'],
			'position_top' => $arrData['position_top'],
			'position_left' => $arrData['position_left'],
		];

        // BOARDS
        if($arrData['type'] == 0){

            //$data['guid'] = $this->generateGUID($arrData['content']);
            $data['icon_ID'] = $arrData['icon_ID'];
            $data['color'] = $arrData['color'];

            $numID = $this->boardsModel->updateCardData($data);

        }else{
            $this->cardsModel->updateCardData($data);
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

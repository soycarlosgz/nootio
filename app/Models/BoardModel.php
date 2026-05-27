<?php

namespace App\Models;

use CodeIgniter\Model;

class BoardModel extends Model
{

    protected $table = 'cards';

    protected $returnType  = 'object';

    protected $allowedFields = [
		'icon_ID',
		'type',
		'title',
		'parent_ID',
		'top',
		'left',
		'width',
		'height',
		'zindex',
		'rotation'
	];

    protected $tableFields = [
		'title',
		'color',
		'icon_ID',
		'public_key',
		'guid'
	];

    public function getBoardInfoByID($ID){

        $arrBoardData = $this->select($this->table . '.ID, cb.title, color, cb.icon_ID, cb.public_key, i.filename, parent_ID, type, CONCAT(uc.user_id) as owners, cb.guid')
            ->where($this->table . '.ID', $ID)
            ->join('card_board cb', $this->table . '.ID = cb.card_id', 'LEFT')
            ->join('icons i', $this->table . '.ID = i.ID', 'LEFT')
            ->join('user_card uc', $this->table . '.ID = uc.card_id', 'LEFT')
            ->first();

        return $arrBoardData;

    }

	public function getBoardByPublicKey($strBoardKey)
	{
		$arrBoardData = $this->select($this->table . '.ID, cb.title, color, cb.icon_ID, i.filename, parent_ID, type, public_key, CONCAT(uc.user_id) as owners, cb.guid')
			->where('cb.public_key', $strBoardKey)
			->join('card_board cb', $this->table . '.ID = cb.card_id', 'LEFT')
			->join('icons i', 'cb.icon_ID = i.ID', 'LEFT')
            ->join('user_card uc', $this->table . '.ID = uc.card_id', 'LEFT')
		->first();

		return $arrBoardData;

	}


	public function getBaseBoardsByUserID($user_id){

        if ($user_id === false) {
            return null;
        }

        $arrBoards = $this->select($this->table . '.ID, cb.title, color, public_key, i.ID as icon_ID, i.filename as icon_filename, guid')
            ->where(
                ['uc.user_id' => $user_id,
                'parent_id' => 0,
                'type' => 1 // board
            ])
            ->join('user_card uc', $this->table . '.ID = uc.card_ID', 'LEFT')
            ->join('card_board cb', $this->table . '.ID = cb.card_ID', 'LEFT')
            ->join('icons i', 'cb.icon_ID = i.ID', 'LEFT')
            ->findAll();

        return $arrBoards;
    }

    public function getBoardChildrenCards($ID){

        if ($ID === false) {
            return null;
        }

        // Get all cards from board
        $arrCardsBase = $this->select('*')
        ->where('parent_id', $ID)
        ->findAll();

        // Group them by type;
        $cardsByType = [];
		foreach ($arrCardsBase as $card) {
			$cardsByType[$card->type][$card->ID] = $card->ID;
		}

		// Now We get the individual card type data

		// Boards
		if(!empty($cardsByType[1])){
			$arrBoards = $this->db->table('card_board')
				->select('card_board.*, i.filename, i.title as icontitle')
				->whereIn('card_id', $cardsByType[1] ?? [])
				->join('icons i', 'card_board.icon_ID = i.ID', 'LEFT')
				->get()->getResult();

				// Mapping
				foreach ($arrBoards as $oBoard) {

					// Icon
					$oBoard->icon = (object) [
						'ID' => $oBoard->icon_ID,
						'title' => $oBoard->icontitle,
						'filename' => $oBoard->filename
					];
					unset($oBoard->filename, $oBoard->icontitle);

					// Children count
					$oBoard->children_count = $this->where('parent_ID', $oBoard->card_ID)
						->countAllResults();

				}
		}

		// Notes
		if(!empty($cardsByType[2])){
			$arrNotes = $this->db->table('card_note')
				->whereIn('card_id', $cardsByType[2] ?? [])
				->get()->getResult();
		}

        // Checklists
        if(!empty($cardsByType[3])){
			$arrChecklists = $this->db->table('card_checklist')
				->whereIn('card_id', $cardsByType[3] ?? [])
				->get()->getResult();
        }

		// Color
		if (!empty($cardsByType[4])) {
			$arrColors = $this->db->table('card_color')
				->whereIn('card_id', $cardsByType[4] ?? [])
				->get()->getResult();
		}

		// Links
		if (!empty($cardsByType[5])) {
			$arrLinks = $this->db->table('card_link')
				->whereIn('card_id', $cardsByType[5] ?? [])
				->get()->getResult();

				// Mapping
				foreach ($arrLinks as $link) {
					$link->showImage = (bool) $link->showImage;
					$link->showDescription = (bool) $link->showDescription;
				}
		}

		// Images
		if (!empty($cardsByType[6])) {
			$arrImages = $this->db->table('card_image')
				->whereIn('card_id', $cardsByType[6] ?? [])
				->get()->getResult();

				// Mapping
				foreach ($arrImages as $image) {
					$image->meta = ($image->meta) ? json_decode($image->meta) : $image->meta;
				}
		}

		// Headings
		if (!empty($cardsByType[7])) {
			$arrHeadings = $this->db->table('card_heading')
				->whereIn('card_id', $cardsByType[7] ?? [])
				->get()->getResult();
		}


		// Merging the queries
		$arrCards = [];
		foreach ($arrCardsBase as $baseCard) {

			// Switch per card type
			$checkCard = match ($baseCard->type) {
				'1' => $arrBoards,
				'2' => $arrNotes,
				'3' => $arrChecklists,
				'4' => $arrColors,
				'5' => $arrLinks,
				'6' => $arrImages,
				'7' => $arrHeadings
			};

			// Merge type card into base card
			if (is_array($checkCard)){
				foreach($checkCard as $card){
					if($baseCard->ID == $card->card_ID){

						// Merge key and value
						foreach ($card as $key => $value) {
							$baseCard->$key = $value;
						}
						$arrCards[] = $baseCard;
					}
				}
			}

		}

		return $arrCards;

    }

    public function createCard($rawData){

        $entityID = $this->insert([
            'type'   => 1,
            'parent_ID' => $rawData['parent_ID'],
        ]);

        $this->db->table('user_card')
            ->insert([
                'user_ID' => $rawData['owner_ID'],
                'card_ID' => $entityID,
                'permission' => 0
            ]);

        $this->db->table('card_board')
            ->insert([
                'card_ID' => $entityID,
                'title'   => $rawData['title'] ?? '',
                'color'   => $rawData['color'] ?? 'teal',
                'icon_ID' => $rawData['icon_ID'] ?? '',
                'guid' => $rawData['guid'],
                'public_key' => $this->generatePublicKey()
            ]);

        return $entityID;

    }

    public function generatePublicKey($length = 12)
	{
		do {
			$key = bin2hex(random_bytes($length / 2));
			$this->builder()->resetQuery();
			$exists = $this->db->table('card_board')
				->where('public_key', $key)
				->get()->getFirstRow();
		} while ($exists);

		return $key;
	}

    public function updateCardData($rawData)
	{
		$ID = $rawData['ID'];

		// Required Base fields
		$updateData = [
			'top' => $rawData['top'],
			'left' => $rawData['left'],
		];

		// Optional Base fields
		$optionalFields = ['width', 'height', 'zindex', 'rotation'];
		foreach ($optionalFields as $field) {
			if (array_key_exists($field, $rawData)) {
				$updateData[$field] = $rawData[$field];
			}
		}

		// Base table update
		$this->where('ID', $ID)
			->set($updateData)
			->update();

        // Board table
        $arrDataToUpdate = array_intersect_key($rawData, array_flip($this->tableFields));
        if (!empty($arrDataToUpdate)) {
			$this->db->table('card_board')
				->where('card_ID', $ID)
				->set($arrDataToUpdate)
				->update();
		}
	}

    public function deleteCard($ID){

        // Base item
        $this->where('ID', $ID)
            ->delete();

        // user relations
        $this->db->table('user_card')
            ->where('card_ID', $ID)
            ->delete();

        // board info
        $this->db->table('card_board')
            ->where('card_ID', $ID)
            ->delete();

    }



}

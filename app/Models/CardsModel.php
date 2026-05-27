<?php

namespace App\Models;

use CodeIgniter\Model;

class CardsModel extends Model
{
    protected $table = 'cards';

	protected $returnType  = 'object';

	protected $allowedFields = [
		'icon_ID',
		'type',
		'parent_ID',
		'top',
		'left',
		'width',
		'height',
		'zindex',
		'rotation'
	];

	public function getCardsCatalogue()
	{
		return $this->db->table('cards_types')
		->get()
        ->getResult();
	}


	public function getCardInfoByID($cardID = false)
    {
        if ($cardID === false) {
            return '';
        }

        $cardData =$this->select('cards.*, user_card.user_ID as owner_ID, user_card.permission')
			->join('user_card', 'user_card.card_id = cards.parent_ID', 'left')
			->where('cards.ID', $cardID)
			->first();

        return $cardData;
    }

    public function getCardPermissions($cardID){

	   	if ($cardID === false) {
	        return '';
	    }

		$cardPermissions = $this->db->table('user_card')
			->where('card_id', $cardID)
			->get()->getResult()[0];

		return $cardPermissions;
	}

	public function getMediaOwners($strFilename, $strType){

		// Find card parent
		if($strType == 'links'){
			$card = $this->db->table('card_link cl')
				->select('c.ID, c.parent_id')
				->join('cards c', 'c.ID = cl.card_ID')
				->where('cl.image', $strFilename)
				->get()->getResult();

		}else if($strType == 'images'){
			$card = $this->db->table('card_image ci')
				->select('c.ID, c.parent_id')
				->join('cards c', 'c.ID = ci.card_ID')
				->where('ci.filename', $strFilename)
				->get()->getResult();
		}

		// If not found return null
		if(empty($card)){
			return null;
		}

		$card = $card[0];

		// Get parent data
		$parent = $this->db->table('cards')
			->select('ID, parent_id, type')
			->where('ID', $card->parent_id)
			->get()->getResult()[0];

		// If is not a board board iterate
		if ($parent->type != 1){
			$parent = $this->db->table('cards')
				->select('ID, parent_id, type')
				->where('ID', $parent->parent_id)
				->get()->getResult()[0];
		}

		// Get permissions
		$cardPermissions = $this->db->table('user_card')
			->where('card_id', $parent->ID)
			->get()->getResult()[0];

		return $cardPermissions;

	}

}

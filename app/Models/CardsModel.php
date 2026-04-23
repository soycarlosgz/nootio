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
		'content',
		'parent_ID',
		'top',
		'left',
		'width',
		'height',
		'zindex',
		'rotation'
	];

    public function getCardInfoByID($ID = false)
    {
        if ($ID === false) {
            return '';
        }

        $cardData = $this->where(['ID' => $ID])->first();

        return $cardData;
    }


	public function getCardsCatalogue()
	{
		return $this->db->table('cards_types')
		->get()
        ->getResult();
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

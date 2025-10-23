<?php

namespace App\Models;

use CodeIgniter\Model;

class CardsModel extends Model
{
    protected $table = 'cards';

    protected $returnType  = 'object';

    protected $allowedFields = [
            'content',
            'color',
            'type',
            'parent_ID',
            'position_top',
            'position_left',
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

}

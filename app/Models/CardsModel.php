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

}

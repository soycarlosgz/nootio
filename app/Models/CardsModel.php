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

    /* Types
     0 = board
     1 = note
     2 = checklist
     3 = 
     4 = 
     5 = 
    */

    public function getCardInfoByID($ID = false)
    {
        if ($ID === false) {
            return '';
        }

        $cardData = $this->where(['ID' => $ID])->first();

        return $cardData;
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

	public function getCardsOfParent($ID)
	{
		$arrCards = $this->select(
            $this->table . '.ID,
            content,
            type,
            parent_id,
            position_top,
            position_left,
            CASE
                WHEN type = 0 THEN cb.color
                WHEN type = 1 THEN cn.color
                ELSE NULL
            END as color,
            i.ID as icon_ID,
            i.filename as icon_filename,
            guid', false
            )
            ->where('parent_id', $ID)
            ->join('card_board cb', $this->table . '.ID = cb.card_ID', 'LEFT')
            ->join('card_note cn', $this->table . '.ID = cn.card_ID', 'LEFT')
            ->join('icons i', 'cb.icon_id = i.ID', 'LEFT')
            ->findAll();

            return $arrCards;
	}

	public function updateCardData($rawData)
	{
		$ID = $rawData['ID'];

        // Base item
        $this->where('ID', $ID)
        	->set([
	         	'ID' => $rawData['ID'],
				//'content' => $rawData['content'],
				'color' => $rawData['color'],
				'position_top' => $rawData['position_top'],
				'position_left' => $rawData['position_left'],
             ])
            ->update();
	}

	public function createCard($rawData){

		$data = [
            'content'   => $rawData['content'],
            'color'   => $rawData['color'],
            'type'   => $rawData['type'],
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        if($rawData['type'] == 'board'){

        	$this->db->table('card_board')
            ->insert([
                'guid' => $rawData['guid'],
                'card_ID' => $entityID,
                'icon_ID' => $rawData['icon_id']
            ]);

            $this->db->table('user_card')
                ->insert([
                    'user_ID' => $rawData['owner_ID'],
                    'card_ID' => $entityID
                ]);
        }

        return $entityID;
	}

}

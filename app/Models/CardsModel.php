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

	public function getCardsOfParent($ID)
	{
		$arrCards = $this->select(
            $this->table . '.ID,
            CASE
                WHEN type = 2 THEN cc.checklist
                ELSE content
            END as content,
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
            ->join('card_checklist cc', $this->table . '.ID = cc.card_ID', 'LEFT')
            ->join('icons i', 'cb.icon_id = i.ID', 'LEFT')
            ->findAll();

            return $arrCards;
	}


}

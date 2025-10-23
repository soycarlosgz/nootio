<?php

namespace App\Models;

use CodeIgniter\Model;

class BoardModel extends Model
{
    protected $table = 'cards';

    protected $returnType  = 'object';

    protected $allowedFields = [
    	'color',
    	'icon_ID',
        'type',
        'content',
        'parent_ID',
        'position_top',
        'position_left',
    ];


    public function getBoardInfoByID($ID){

        $arrBoardData = $this->select($this->table . '.ID, content, color, cb.icon_ID, i.filename, parent_ID, type, CONCAT(uc.user_id) as owners, cb.guid')
            ->where($this->table . '.ID', $ID)
            ->join('card_board cb', $this->table . '.ID = cb.card_id', 'LEFT')
            ->join('icons i', $this->table . '.ID = i.ID', 'LEFT')
            ->join('user_card uc', $this->table . '.ID = uc.card_id', 'LEFT')
            ->first();

        return $arrBoardData;

    }

	public function getBoardByGUID($strGUID)
	{
		$arrBoardData = $this->select($this->table . '.ID, content, color, cb.icon_ID, i.filename, parent_ID, type, CONCAT(uc.user_id) as owners, cb.guid')
			->where('cb.guid', $strGUID)
			->join('card_board cb', $this->table . '.ID = cb.card_id', 'LEFT')
			->join('icons i', $this->table . '.ID = i.ID', 'LEFT')
            ->join('user_card uc', $this->table . '.ID = uc.card_id', 'LEFT')
		->first();

		return $arrBoardData;

	}


	public function getBaseBoardsByUserID($user_id){

        if ($user_id === false) {
            return null;
        }

        $arrBoards = $this->select($this->table . '.ID, content, color, i.ID as icon_ID, i.filename as icon_filename, guid')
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

        $arrCards = $this->select(
            $this->table . '.ID,
            CASE
                WHEN type = 1 THEN cb.content
                WHEN type = 2 THEN cn.content
                WHEN type = 3 THEN cc.checklist
                WHEN type = 4 THEN ccl.content
                ELSE NULL
            END as content,
            type,
            parent_id,
            position_top,
            position_left,
            CASE
                WHEN type = 1 THEN cb.color
                WHEN type = 2 THEN cn.color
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
            ->join('card_color ccl', $this->table . '.ID = ccl.card_ID', 'LEFT')
            ->join('icons i', 'cb.icon_id = i.ID', 'LEFT')
            ->findAll();

            return $arrCards;
    }

    public function createCard($rawData){

        $data = [
            'content'   => $rawData['content'],
            'type'   => 1,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        $this->db->table('user_card')
            ->insert([
                'user_ID' => $rawData['owner_ID'],
                'card_ID' => $entityID,
                'permission' => 0
            ]);

        $this->db->table('card_board')
            ->insert([
                'guid' => $rawData['guid'],
                'card_ID' => $entityID,
                'color'   => $rawData['color'],
                'icon_ID' => $rawData['icon_ID']
            ]);

        return $entityID;

    }

    public function updateCardData($rawData)
	{
		$ID = $rawData['ID'];

        // Base item
        $this->where('ID', $ID)
        	->set([
				'position_top' => $rawData['position_top'],
				'position_left' => $rawData['position_left'],
             ])
            ->update();

        // Board table
        $this->db->table('card_board')
        	->where('card_ID', $ID)
            ->set([
                'content' => $rawData['content'],
                'color'   => $rawData['color'],
                'icon_ID' => $rawData['icon_ID']
            ])
            ->update();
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

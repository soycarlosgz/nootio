<?php

namespace App\Models;

use CodeIgniter\Model;

class NotesModel extends Model
{
    protected $table = 'cards';

    protected $returnType  = 'object';

    protected $allowedFields = [
    	'icon_ID',
        'type',
        'content',
        'parent_ID',
        'position_top',
        'position_left',
    ];

    public function createCard($rawData){

        $data = [
            'type'   => 1,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        $this->db->table('card_note')
            ->insert([
                'content'   => $rawData['content'],
                'card_ID' => $entityID,
                'color'   => $rawData['color']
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

        // Note table
        $this->db->table('card_note')
        	->where('card_ID', $ID)
            ->set([
                'content' => $rawData['content'],
                'color'   => $rawData['color']
            ])
            ->update();
	}

    public function deleteCard($ID){

        // Base item
        $this->where('ID', $ID)
            ->delete();

        // Note info
        $this->db->table('card_note')
            ->where('card_ID', $ID)
            ->delete();

    }



}
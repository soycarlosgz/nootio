<?php

namespace App\Models;

use CodeIgniter\Model;

class ChecklistModel extends Model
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
            'content'   => '',
            'type'   => 2,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        // Checklist table
        $this->db->table('card_checklist')
            ->insert([
                'card_ID' => $entityID,
                'checklist'   => $rawData['content']
            ]);

        return $entityID;

    }

    public function updateCardData($rawData)
	{
		$ID = $rawData['ID'];

        // Base table
        $this->where('ID', $ID)
        	->set([
				'position_top' => $rawData['position_top'],
				'position_left' => $rawData['position_left'],
             ])
            ->update();

        // Checklist table
        $this->db->table('card_checklist')
            ->where('card_ID', $ID)
            ->set([
                'checklist'   => $rawData['content']
            ])
            ->update();
	}

    public function deleteCard($ID){

        // Base table
        $this->where('ID', $ID)
            ->delete();

        // Checklist table
        $this->db->table('card_checklist')
            ->where('card_ID', $ID)
            ->delete();

    }



}
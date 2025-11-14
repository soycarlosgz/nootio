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

    protected $tableFields = [
		'checklist',
	];

    public function createCard($rawData){

        $data = [
            'type'   => 3,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        // Checklist table
        $this->db->table('card_checklist')
            ->insert([
                'card_ID' => $entityID,
                'checklist'   => $rawData['checklist'] ?? ''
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
        $arrDataToUpdate = array_intersect_key($rawData, array_flip($this->tableFields));
		if (!empty($arrDataToUpdate)) {
			$this->db->table('card_checklist')
				->where('card_ID', $ID)
				->set($arrDataToUpdate )
				->update();
		}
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

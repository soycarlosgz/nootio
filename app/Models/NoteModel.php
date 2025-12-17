<?php

namespace App\Models;

use CodeIgniter\Model;

class NoteModel extends Model
{
    protected $table = 'cards';

    protected $returnType  = 'object';

    protected $allowedFields = [
        'type',
        'parent_ID',
        'position_top',
        'position_left',
    ];

    protected $tableFields = [
		'content',
		'color',
		'width',
		'height'
	];

    public function createCard($rawData){

        $data = [
            'type'   => 2,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        $this->db->table('card_note')
            ->insert([
                'content'   => $rawData['content'] ?? '',
                'card_ID' => $entityID,
                'color'   => $rawData['color'] ?? 'teal'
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
        $arrDataToUpdate = array_intersect_key($rawData, array_flip($this->tableFields));
		if (!empty($arrDataToUpdate)) {
			$this->db->table('card_note')
				->where('card_ID', $ID)
				->set($arrDataToUpdate)
				->update();
		}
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

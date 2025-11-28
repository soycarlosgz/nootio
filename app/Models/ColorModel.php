<?php

namespace App\Models;

use CodeIgniter\Model;

class ColorModel extends Model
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
		'color',
	];

    public function createCard($rawData){

        $data = [
            'type'   => 4,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        $this->db->table('card_color')
            ->insert([
                'color'   => $rawData['color'] ?? '',
                'card_ID' => $entityID,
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

        // Color table
        $arrDataToUpdate = array_intersect_key($rawData, array_flip($this->tableFields));
		if (!empty($arrDataToUpdate)) {
			$this->db->table('card_color')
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
        $this->db->table('card_color')
            ->where('card_ID', $ID)
            ->delete();

    }
}

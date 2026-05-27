<?php

namespace App\Models;

use CodeIgniter\Model;

class HeadingModel extends Model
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

    protected $tableFields = [
    	'title',
     	'content',
     	'color',
    	'family',
	];

    public function createCard($rawData){

        $data = [
            'type'   => 7,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        $this->db->table('card_heading')
            ->insert([
                'content'   => $rawData['content'],
                'card_ID' => $entityID,
                'family' => $rawData['family'],
                'color' => $rawData['color'],
            ]);

        return $entityID;

    }

    public function updateCardData($rawData)
	{
		$ID = $rawData['ID'];

		// Required Base fields
		$updateData = [
			'top' => $rawData['top'],
			'left' => $rawData['left'],
		];

		// Optional Base fields
		$optionalFields = ['width', 'height', 'zindex', 'rotation'];
		foreach ($optionalFields as $field) {
			if (array_key_exists($field, $rawData)) {
				$updateData[$field] = $rawData[$field];
			}
		}

		// Base table update
		$this->where('ID', $ID)
			->set($updateData)
			->update();

        // heading table
        $arrDataToUpdate = array_intersect_key($rawData, array_flip($this->tableFields));
		if (!empty($arrDataToUpdate)) {
			$this->db->table('card_heading')
				->where('card_ID', $ID)
				->set($arrDataToUpdate)
				->update();
		}
	}

    public function deleteCard($ID){

        // Base item
        $this->where('ID', $ID)
            ->delete();

        // heading info
        $this->db->table('card_heading')
            ->where('card_ID', $ID)
            ->delete();

    }
}

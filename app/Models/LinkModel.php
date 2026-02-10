<?php

namespace App\Models;

use CodeIgniter\Model;

class LinkModel extends Model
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
		'url',
		'link_type',
		'showImage',
		'showDescription',
		'title',
		'image',
		'description',
		'color'
	];

    public function createCard($rawData){

        $data = [
            'type'   => 5,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        $this->db->table('card_link')
            ->insert([
                'url'   => $rawData['url'] ?? '',
                'card_ID' => $entityID,
                'link_type' => 0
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


        // Link table
        $arrDataToUpdate = array_intersect_key($rawData, array_flip($this->tableFields));
		if (!empty($arrDataToUpdate)) {

			if (isset($arrDataToUpdate['showImage'])) {
				$arrDataToUpdate['showImage'] ? 1 : 0;
			}

			if (isset($arrDataToUpdate['showDescription'])) {
				$arrDataToUpdate['showDescription'] ? 1 : 0;
			}

			$this->db->table('card_link')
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
        $this->db->table('card_link')
            ->where('card_ID', $ID)
            ->delete();

    }
}

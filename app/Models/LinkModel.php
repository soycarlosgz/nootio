<?php

namespace App\Models;

use CodeIgniter\Model;

class LinkModel extends Model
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

    public function deleteCard($ID, $userID){

    	// Retrieve data to delete related image
	    $card = $this->db->table('card_link')
	    		->where('card_ID', $ID)
	            ->get()->getRow();

	    // If it has file, delete it
	    $strPath = WRITEPATH . 'uploads/links/' . $userID . '/' . $card->image;
	    if (is_file($strPath)) {
	        unlink($strPath);
	    }

        // Base item
        $this->where('ID', $ID)
            ->delete();

        // Note info
        $this->db->table('card_link')
            ->where('card_ID', $ID)
            ->delete();

    }
}

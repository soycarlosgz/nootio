<?php

namespace App\Models;

use CodeIgniter\Model;

class ImageModel extends Model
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

	];

    public function createCard($rawData){

        $data = [
            'type'   => 6,
            'parent_ID' => $rawData['parent_ID'],
        ];

        $entityID = $this->insert($data);

        $this->db->table('card_image')
            ->insert([
                'filename'   => $rawData['filename'] ?? NULL,
                'meta'   => $rawData['meta'] ?? NULL,
                'card_ID' => $entityID,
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

        // Image table
        $arrDataToUpdate = array_intersect_key($rawData, array_flip($this->tableFields));
		if (!empty($arrDataToUpdate)) {
			$this->db->table('card_image')
				->where('card_ID', $ID)
				->set($arrDataToUpdate )
				->update();
		}
	}

    public function deleteCard($ID, $userID){

    	// Retrieve data to delete related image
	    $card = $this->db->table('card_image')
	    		->where('card_ID', $ID)
	            ->get()->getRow();

	    // If it has file, delete it
	    $strPath = WRITEPATH . 'uploads/images/' . $userID . '/' . $card->filename;
	    if (is_file($strPath)) {
	        unlink($strPath);
	    }

        // Base item
        $this->where('ID', $ID)
            ->delete();

        // Image info
        $this->db->table('card_image')
            ->where('card_ID', $ID)
            ->delete();

    }

    // Updates image information
    public function updateImage($arrData){

   		// Base table update
		$this->db->table('card_image')
			->where('card_ID', $arrData['cardID'])
			->set(['filename' => $arrData['filename'],
					'meta' => $arrData['meta']
			])
			->update();

    }
}

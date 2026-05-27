<?php

namespace App\Libraries;

use App\Models\CardsModel;

use App\Models\BoardsModel;
use App\Models\NotesModel;
use App\Models\ChecklistModel;
use App\Models\ColorModel;
use App\Models\ImageModel;
use App\Models\HeadingModel;

class CardLibrary {

	// Groups hardcoded for now
	private static array $arrGroups = [
	    'basic' => ['note', 'checklist', 'color', 'link', 'image', 'board', 'heading'],
	    //'art' 	=> ['color', 'image'],
	    //'WIP'   => ['board']
	];

	public static function getCardsCatalogue()
	{
		$noteModel = model(CardsModel::class);
		$arrCards = $noteModel->getCardsCatalogue();

		// Generating the library
		$arrLibrary = [];
		foreach($arrCards as $oCard){

			$model = "App\\Models\\" . ucfirst($oCard->name) ."Model";

			// Class Verification
			if (!class_exists($model)) {
				$model = Null;
			}

			$arrLibrary[$oCard->ID] = [
				'ID' => $oCard->ID,
				'key' => $oCard->name,
				'name' => $oCard->displayName,
				'icon' => $oCard->icon,
				'model' => $model
			];
		}

		return $arrLibrary;

	}

	// Returns the base cards class
	public static function getBaseCardModel(){

		$db = \Config\Database::connect();
		return new CardsModel($db);

	}

	/*
	* Retriving card by id
	*/
	public static function getCardConfig(int $id): array {

		foreach (self::getCardsCatalogue() as $item) {
			if ($item['ID'] == $id) {
				return $item;
			}
		}
		throw new Exception("Card ID not found: $id");
	}

	public static function getCardModelByID(int $id) {
		$db = \Config\Database::connect();
		$config = self::getCardConfig($id);
		return new $config['model']($db);
	}

	/*
	* Retriving card by key
	*/
	public static function getCardConfigByKey(string $key): array {
		foreach (self::getCardsCatalogue() as $item) {
			if ($item['key'] === $key) {
				return $item;
			}
		}
		throw new Exception("Card key not found: $key");
	}

	public static function getCardModelByKey(string $key) {
		$db = \Config\Database::connect();
		$config = self::getCardConfigByKey($key);
		return new $config['model']($db);
	}

	/*
	* Retrieving lists
	*/
	public static function getPublicList(): array {
		return array_map(function($item, $ID) {
			return [
				'ID'   => $item['ID'],
				'key'  => $item['key'],
				'name' => $item['name'],
				'icon' => $item['icon'],
			];
		}, self::getCardsCatalogue(), array_keys(self::getCardsCatalogue()));
	}

	public static function getPublicListGrouped(): array {

		$grouped = [];

		// Create an indexed card group for fast lookup
	    $cardsByKey = [];
	    foreach (self::getCardsCatalogue() as $card) {
	        $cardsByKey[$card['key']] = $card;
	    }

		// Set Items with content viewable by public
		foreach(self::$arrGroups as $groupName => $arrKeys) {
			foreach ($arrKeys as $key) {

				$card = $cardsByKey[$key];

				$grouped[$groupName][] = [
					'ID'   => $card['ID'],
					'key'  => $card['key'],
					'name' => $card['name'],
					'icon' => $card['icon'],
				];

			}
		}

		return $grouped;
	}
}

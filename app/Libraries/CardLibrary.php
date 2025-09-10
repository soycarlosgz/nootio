<?php

namespace App\Libraries;

use App\Models\CardsModel;

use App\Models\BoardsModel;
use App\Models\NotesModel;
use App\Models\ChecklistModel;
use App\Models\ColorModel;

class CardLibrary {

	private static array $cardList = [
		0 => [
			'ID'	 => 0,
			'key'	 => 'board',
			'name'   => 'Board',
			'icon'   => 'fa-solid fa-book',
			'model'  => BoardsModel::class,
		],
		1 => [
			'ID'	=> 1,
			'key'   => 'note',
			'name'  => 'Note',
			'icon'  => 'fa-regular fa-note-sticky',
			'model' => NotesModel::class,
		],
		2 => [
			'ID'	 => 2,
			'key'   => 'checklist',
			'name'  => 'Checklist',
			'icon'  => 'fa-solid fa-list-ul',
			'model' => ChecklistModel::class,
		],
		3 => [
			'ID'	 => 3,
			'key'   => 'color',
			'name'  => 'Color',
			'icon'  => 'fa-solid fa-palette',
			'model' => ColorModel::class,
		]
	];

	private static array $arrGroups = [
	    'basic' => ['note', 'checklist', 'color'],
	    'art' 	=> ['color'],
	    'WIP'   => ['board', 'note'],
	];

	// Returns the base cards class
	public static function getBaseCardModel(){

		$db = \Config\Database::connect();
		return new CardsModel($db);

	}

	/* 
	* Retriving card by id
	*/
	public static function getCardConfig(int $id): array {
		foreach (self::$cardList as $item) {
			if ($item['ID'] === $id) {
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
		foreach (self::$cardList as $item) {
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
		}, self::$cardList, array_keys(self::$cardList));
	}

	public static function getPublicListGrouped(): array {

		$grouped = [];

		// Create an indexed card group for fast lookup
	    $cardsByKey = [];
	    foreach (self::$cardList as $card) {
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
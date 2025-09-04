<?php

namespace App\Libraries;

use App\Models\CardsModel;

use App\Models\BoardsModel;
use App\Models\NotesModel;
use App\Models\ChecklistModel;

class CardLibrary {

	private static array $cardList = [
		0 => [
			'key'	=> 'board',
			'name'   => 'Board',
			'icon'   => 'fa-solid fa-book',
			'model'  => BoardsModel::class,
			'group'  => 'WIP',
		],
		1 => [
			'key'   => 'note',
			'name'  => 'Note',
			'icon'  => 'fa-regular fa-note-sticky',
			'model' => NotesModel::class,
			'group' => 'basic',
		],
		2 => [
			'key'   => 'checklist',
			'name'  => 'Checklist',
			'icon'  => 'fa-solid fa-list-ul',
			'model' => ChecklistModel::class,
			'group' => 'basic',
		]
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
		if (!isset(self::$cardList[$id])) {
			throw new Exception("Tipo de carta desconocido: $id");
		}
		return self::$cardList[$id];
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
		throw new Exception("Tipo de carta desconocido: $key");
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
				'ID'   => $ID, // index
				'key'  => $item['key'],
				'name' => $item['name'],
				'icon' => $item['icon'],
			];
		}, self::$cardList, array_keys(self::$cardList));
	}

	public static function getPublicListGrouped(): array {

		$grouped = [];

		// Set Items with content viewable by public
		foreach (self::$cardList as $ID => $item) {
			$grouped[$item['group']][] = [
				'ID'   => $ID, // index
				'key'  => $item['key'],
				'name' => $item['name'],
				'icon' => $item['icon'],
			];
		}

		$ordered = [];

		// Order Items based on arrayOrder
		$arrayOrder = ['basic', 'WIP'];
		foreach ($arrayOrder as $groupName) {
			if (isset($grouped[$groupName])) {
				$ordered[$groupName] = $grouped[$groupName];
				unset($grouped[$groupName]);
			}
		}

		return $ordered;
	}
}
<?php

namespace App\Controllers\API\V1;

use App\Models\IconsModel;

class IconsAPIController extends BaseAPIController{

	protected IconsModel $iconsModel;

	public function __construct()
	{
		$this->iconsModel = new IconsModel();
    }

	public function getList($strSearch = ''){

		// Cleans search text
		$strSearch = $this->normalizeString($strSearch);

		// Get all icons
		$arrSearchIcons = $this->iconsModel->getIconsList();

		// Filter Icons for the search
		$arrResultcons = [];
		foreach($arrSearchIcons as $oIcon){

			$numScore = $this->calculateIconScore($strSearch, $oIcon);
			if ($numScore <= 0){
				continue;
			}

			$oIcon->score = $numScore;
			$arrResultcons[] = $oIcon;

		}

		// Sort By Score DESC
		usort($arrResultcons, fn($a, $b) => $b->score <=> $a->score);

	    return $this->respondAPI($arrResultcons);
	}

	// Clean search
	private function normalizeString(string $str): string {

		$str = strtolower($str);
		$str = trim($str);

		// Converts into closer [az] equivalent
		$str = iconv('UTF-8', 'ASCII//TRANSLIT', $str);
		// Removes special chars
		$str = preg_replace('/[^a-z0-9\s]/', ' ', $str);
		// Removes duplicated spaces
		$str = preg_replace('/\s+/', ' ', $str);

		return trim($str);
	}

	// Clears plural text into singular one.
	private function singularizeString(string $token): string {

		// ===== General words
		// categories -> category
		if (str_ends_with($token, 'ies'))
			return substr($token, 0, -3) . 'y';

		// symbols -> symbol
		if (
			str_ends_with($token, 's')
			&& strlen($token) > 3
		) {
			return substr($token, 0, -1);
		}

		return $token;
	}

	// Search score calculation
	private function calculateIconScore(string $strSearch, object $oIcon): int {

		$numScore = 0;
		$arrAliases = explode(',', $oIcon->aliases);
		$arrKeywords = explode(',', $oIcon->keywords);
		$arrTokens = explode(' ', $strSearch);

		// Normalization of strings
		$strTitle = $this->normalizeString($oIcon->title);
		$arrTokens = array_map(function($strToken) {
			$strToken = $this->normalizeString($strToken);
			$strToken = $this->singularizeString($strToken);
			return $strToken;
		}, $arrTokens);
		$arrAliases = array_map(function($strAlias) {
			return $this->normalizeString($strAlias);
		}, $arrAliases);
		$arrKeywords = array_map(function($strKeyword) {
			return $this->normalizeString($strKeyword);
		}, $arrKeywords);

		// =================== Scoring first Letter if
		// 	- its not a blocked keyword
		// 	- its not the actual name of the icon
		$strFirstLetter = $strSearch[0] ?? '';
		$arrBlockedSearches = [
			'letter',
			'alphabet',
			'number',
			'symbol'
		];
		if(
			!array_intersect($arrTokens, $arrBlockedSearches) &&
			$strFirstLetter == $oIcon->filename
		){
			$numScore += 5000;
		}

		// =================== Scoring title
		// Exact title
		if ($strTitle === $strSearch || in_array($strSearch, $arrAliases)){
			$numScore += 100;

		// Starts with
		}else if (str_starts_with($strTitle, $strSearch)){
			$numScore += 50;

		// Contains
		}else if (str_contains($strTitle, $strSearch)){
			$numScore += 30;
		}

		// =================== Scoring tokens (partial word finds)
		foreach ($arrTokens as $strToken) {

			if (!$strToken){
				continue;
			}

			// Title contains token
			if (str_contains($strTitle, $strToken)){
				$numScore += 10;
			}

			// =================== Scoring keywords
			foreach ($arrKeywords as $strKeyword) {

				// Exact keyword
				if ($strKeyword === $strToken){
					$numScore += 20;
				}

				// Partial keyword
				else if (str_contains($strKeyword, $strToken)){
					$numScore += 5;
				}
			}

		}

		return $numScore;
	}

}

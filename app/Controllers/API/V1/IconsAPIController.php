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

		/*echo '<pre>';
		print_r($arrSearchIcons);
		die();*/

		// Filter Icons for the search
		$arrResultcons = [];
		foreach($arrSearchIcons as $oIcon){

			$numScore = 0;

			if($strSearch){
				$numScore = $this->calculateIconScore($strSearch, $oIcon);
				if ($numScore <= 0){
					continue;
				}
			}

			$oIcon->score = $numScore;
			$arrResultcons[] = $oIcon;

		}

		/*echo '<pre>';
		print_r($arrResultcons);
		die();*/

		// Sort By Score DESC
		usort($arrResultcons, function($a, $b){

			// ================= Score DESC
			if ($a->score !== $b->score){
				return $b->score <=> $a->score;
			}

			// ================= Category order ASC
			if ($a->cat_order !== $b->cat_order){
				return $a->cat_order <=> $b->cat_order;
			}

			// ================= Subcategory order ASC
			if ($a->subcat_order !== $b->subcat_order){
				return $a->subcat_order <=> $b->subcat_order;
			}

			// ================= Display order ASC
			return $a->display_order <=> $b->display_order;
		});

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

		// Add Categories names as keywords
		$arrKeywords[] = $oIcon->cat_title;
		$arrKeywords[] = $oIcon->subcat_title;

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

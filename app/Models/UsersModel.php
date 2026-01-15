<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{
    protected $table = 'users';

    protected $allowedFields = [
        'username',
        'displaytitle',
        'google_id',
        'email',
        'public_key',
        'icon_ID',
        'icon_color',
        'icon_bg_color',
    ];

    public function getUser($id = false)
    {
        if ($id === false) {
            return;
        }

        $arrUser = $this->select($this->table . '.ID, username, displaytitle, level, email, public_key, icon_ID as icon_id, i.filename as icon_filename, i.title as icon_title, icon_color, icon_bg_color')
        	->where([$this->table . '.ID' => $id])
        	->join('icons i', $this->table . '.icon_ID = i.ID', 'LEFT')
        	->asObject()->first();

        return $arrUser;
    }

    public function getUserByGoogle($id = false)
    {
        if ($id === false) {
            return ['error' => 'no id provided'];
        }

        return $this->where(['google_id' => $id])->asObject()->first();
    }

    public function getUserByEmail($email)
    {
        if ($email === false) {
        	return ['error' => 'no email provided'];
        }

        return $this->where(['email' => $email])->asObject()->first();
    }

	public function updateGoogleSub($id, $google_id)
	{
		if ($id === false || $google_id === false) {
			return ['error' => 'no email or valid google_id provided'];
		}

		$this->where('ID', $id)
			->set([
			'google_id' => $google_id,
		])->update();

	}

	public function createUser($arrData, $ensureUniqueUsername = false)
	{

		if ($arrData['username'] === false || $arrData['email'] === false || $arrData['level'] === false) {
			return ['error' => 'cannot create, no username, level or email provided'];
        }

		$username = $arrData['username'];
		if ($ensureUniqueUsername) {
			$username = $this->ensureUniqueUsername($arrData['username']);
		}

		$cleanData = [
			'username'		=> $arrData['username'],
			'displaytitle'  => $arrData['displaytitle'],
			'email'    		=> $arrData['email'],
			'google_id'		=> $arrData['google_id'] ?? '',
			'level'      	=> $arrData['level'] ?? 'guest',
			'created_at'	=> date('Y-m-d H:i:s'),
			'public_key'	=> $this->generatePublicKey()
        ];

		$newUserID = $this->insert($cleanData);

		return $this->find($newUserID);

	}

	public function generatePublicKey($length = 12)
	{
		do {
			$key = bin2hex(random_bytes($length / 2));
			$this->builder()->resetQuery();
			$exists = $this->where('public_key', $key)->first();
		} while ($exists);

		return $key;
	}

	public function ensureUniqueUsername($baseUsername)
	{

	    $finalUsername = $original = $baseUsername;
	    $counter = 1;

	    // Mientras exista en DB, agrega sufijos
	    while ($this->where('username', $finalUsername)->first()) {
	        $finalUsername = $original . $counter;
	        $counter++;
	    }

	    return $finalUsername;
	}

	public function updateUserData($arrData){

		$this->where('ID', $arrData['ID'])
			->set([
			'displaytitle' => $arrData['displaytitle'],
			//'email' => $arrData['email']
		])->update();

	}

	public function updateUserIcon($arrData){

		$this->where('ID', $arrData['ID'])
			->set([
			'icon_ID' => $arrData['icon_ID'],
			'icon_color' => $arrData['icon_color'],
			'icon_bg_color' => $arrData['icon_bg_color'],
		])->update();

	}

}

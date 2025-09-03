<?php

namespace App\Models;

use CodeIgniter\Model;

class IconsModel extends Model
{
    protected $table = 'icons';

    protected $returnType  = 'object';

    protected $allowedFields = [
            'ID',
            'title',
            'filename',
        ];

    public function getIconsList(){

        $arrBoards = $this->select('*')->findAll();

        return $arrBoards;
    }

}

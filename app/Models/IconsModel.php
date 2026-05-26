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
            'category'
        ];

    public function getIconsList(){

        $arrBoards = $this->select('icons.*, ic.title as cat_title, ic.display_order as cat_order, is.title as subcat_title, is.display_order as subcat_order,')
        ->join('icon_category ic', 'ic.ID = icons.category', 'left')
        ->join('icon_category is', 'is.ID = icons.subcategory', 'left')
        ->findAll();

        return $arrBoards;
    }

}

<?php

namespace App\Models;

use CodeIgniter\Model;


class ProductModel extends Model{

    protected $table = 'product_details';

    public function totalProducts(){

        return $this->where('is_deleted = 0')->countAllResults();
    }

}




?>
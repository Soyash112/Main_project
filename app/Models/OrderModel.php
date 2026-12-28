<?php

namespace App\Models;

use CodeIgniter\Model;


class OrderModel extends Model{

    protected $table = 'orders';

    public function totalOrders(){
        
            return $this->where('is_deleted = 0')->countAllResults();

    }
}


?>
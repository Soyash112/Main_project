<?php

namespace App\Models;
use CodeIgniter\Model;



class AdminOrderModel extends Model{

    protected $table = 'orders';

    public function orderCount() {

    return $this->select('id, user_id, customer_id, status_id, total_amount, is_deleted, created_at, updated_at')->where('is_deleted = 0')->countAllResults();

    }
}


?>
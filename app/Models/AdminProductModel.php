<?php 

namespace App\Models;
use CodeIgniter\Model;


class AdminProductModel extends Model{

    protected $table = 'order_details';


    public function totalProductOrdered() {

    return $this->selectSum('quantity', 'total_order')->where('is_deleted = 0')->first()['total_order'] ?? 0;

    }


}



?>
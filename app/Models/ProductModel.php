<?php

namespace App\Models;

use CodeIgniter\Model;


class ProductModel extends Model{

    protected $table = 'product_details as p';

    public function totalProducts(){

        return $this->where('is_deleted = 0')->countAllResults();
    }

    public function topProducts(){
        
        return $this->select('p.product_name,p.gtin, p.price,COUNT(od.order_id) AS total_count,p.stocks AS available_stock,SUM(od.quantity) AS total_orders')->join('order_details as od', 'p.id = od.product_id')->where('p.is_deleted = 0')->groupBy(['p.product_name', 'p.gtin', 'p.price', 'p.stocks'])->orderBy('total_orders', 'DESC')->limit(5)->get()->getResultArray();
    }

    public function allProducts(){
        
        return $this->select('p.product_name , p.price, SUM(od.quantity) AS total_quantity, p.status')->join('order_details as od','p.id = od.product_id','left')->where('p.is_deleted = 0')->groupBy(['p.product_name', 'p.price', 'p.status'])->get()->getResultArray() ;
    }

}




?>
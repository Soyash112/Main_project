<?php

namespace App\Models;

use CodeIgniter\Model;


class ProductModel extends Model{

    protected $table = 'product_details';

    protected $allowedFields = [
    'product_name',
    'gtin',
    'category_id',
    'price',
    'status',
    'stocks',
    'is_deleted'
];

    public function countOfProducts(){

        return $this->select('id, product_name, gtin, category_id, price, status, stocks, created_at, updated_at, is_deleted')->where('is_deleted = 0')->countAllResults();
    }

    public function topProducts(){
        
        return $this->select('product_details.product_name,product_details.gtin, product_details.price,COUNT(order_details.order_id) AS total_count,product_details.stocks AS available_stock,SUM(order_details.quantity) AS total_orders')->join('order_details', 'product_details.id = order_details.product_id')->where('product_details.is_deleted = 0')->groupBy(['product_details.product_name', 'product_details.gtin', 'product_details.price', 'product_details.stocks'])->orderBy('total_orders', 'DESC')->limit(5)->get()->getResultArray();
    }

    public function allProducts($parameters = []){
        if(isset($parameters['limit']) && isset($parameters['offset'])){

            $limit = $parameters['limit'];
            $offset = $parameters['offset'];
        }
        
        return $this->select('product_details.id,product_details.product_name , product_details.price, product_details.stocks AS total_quantity, product_details.status')->where('product_details.is_deleted = 0')->limit($limit, $offset)->findAll();
    }

    public function existingProduct($params =[]){
        return $this->select('id, product_name, price, stocks, status')->where('id = ' . $params['id'] . ' AND is_deleted = 0')->first();

    }

    public function updateProduct($updateValue = []){

        $id = $updateValue['id'];
        $updates = $updateValue['updateData'];

        return $this->set($updates)->where('id', $id)->update();
    }

    public function deleteProduct($deleteValue = []){

        $id = $deleteValue['id'];
    return $this->set(['is_deleted' => 1])->where('id', $id)->update();
    }

}




?>
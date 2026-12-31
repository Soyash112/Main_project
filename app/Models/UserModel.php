<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user_details';

    protected $allowedFields = ['role','honorific','first_name','last_name','email','username','password','first_Line_Address','second_Line_Address','State','pincode',];
    public function insertData($signupData){
    
    return $this->insert( $signupData);
    }

    public function clientData($username){
        return $this->select('role, id, honorific, first_name, last_name, email, username, password, first_line_address, second_line_address, State, pincode, created_at, updated_at, is_deleted')->where('username', $username)->first();
    }

    public function totalClient(){
        return $this->select('role, id, honorific, first_name, last_name, email, username, password, first_line_address, second_line_address, State, pincode, created_at, updated_at, is_deleted')->where('role', 2)->where('is_deleted', 0)->countAllResults();
    }

    public function topClient(){
        return $this->select("user_details.id, concat(user_details.first_name, ' ', user_details.last_name) AS full_name, user_details.email, COUNT(DISTINCT orders.id) AS total_orders,COUNT(DISTINCT order_details.product_id) AS total_products, SUM(order_details.quantity) AS total_quantity_sold, COUNT(DISTINCT CASE WHEN orders.status_id = 7 THEN orders.id END) AS cancelled_orders, SUM(order_details.total) AS total_sales")->join('orders', 'orders.user_id = user_details.id')->join('order_details', 'order_details.order_id = orders.id')->where('user_details.role = 2')->where('user_details.is_deleted = 0')->where('orders.is_deleted = 0')->where('order_details.is_deleted = 0')->groupBy('user_details.id')->orderBy('total_orders', 'DESC')->limit(5)->get()->getResultArray();
    }









    
}
<?php

namespace App\Models;

use CodeIgniter\Model;


class OrderModel extends Model{

    protected $table = 'orders';

    public function totalOrders(){
        
            return $this->select('id, user_id, customer_id, status_id, total_amount, is_deleted, created_at, updated_at')->where('is_deleted', 0)->whereIn('orders.status_id', [1, 2, 4, 5])->countAllResults();

    }

    public function orderDetails($params = []){
        if(isset($params['limitOfOrders']) && isset($params['offset']))
        {
            $limitOfOrders = $params['limitOfOrders'];
            $offset = $params['offset'];
        }
        
        return $this->select("orders.id as order_number, product_details.product_name, product_details.gtin, order_details.quantity, order_details.price, order_details.total as amount, customer_details.name as customer_name, CONCAT(customer_details.address, ', ', customer_details.city, ' - ', customer_details.pincode) as customer_address, order_status.status as order_status, orders.created_at as order_date")->join('order_details', 'orders.id = order_details.order_id')->join('product_details', 'order_details.product_id = product_details.id')->join('customer_details', 'orders.customer_id = customer_details.id')->join('order_status', 'orders.status_id = order_status.id')->where('orders.is_deleted = 0')->limit($limitOfOrders, $offset)->findAll();
    }
}


?>
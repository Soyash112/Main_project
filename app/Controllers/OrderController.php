<?php

namespace App\Controllers;
use App\Models\OrderModel;

class OrderController extends BaseController {
    public function orders()
    {
        $orderModel = new OrderModel();

        $limitOfOrders = 15;

        $currentPage = $this->request->getGet('page') ?? 1 ;

        $offset = ($currentPage-1) * $limitOfOrders;
        $sNo = $offset + 1;

        $filterGetorders['limitOfOrders'] = $limitOfOrders;
        $filterGetorders['offset'] = $offset;
        // $filterGetorders['orderSatus'] = $orderStatus;



        $dataOfOrders = $orderModel->orderDetails($filterGetorders);

        $totalOrders = $orderModel -> totalOrders();

        $countOfPages = $totalOrders / $limitOfOrders;

        if($totalOrders % $limitOfOrders != 0){
            $countOfPages = (int)$countOfPages +1;
        }else{
            $countOfPages = (int)$countOfPages;
        }
        
        
    
        return view('orders', ['finalOrders' => $dataOfOrders, 'countOfPages' => $countOfPages, 'currentPage' => $currentPage , 'sNo' => $sNo]);
    }
}
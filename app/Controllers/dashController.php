<?php 


namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\OrderModel;


class dashController extends BaseController{


    public function dashboard(){
        

        $session = session();

        $role = $session->get('role');

        if ($role == 1) {

            return view('adminDashboard');

        } else if ($role == 2) {

            $productModel = new ProductModel();

            $totalProducts = $productModel->totalproducts();

            $orderModel = new OrderModel();

            $totalOrders = $orderModel->totalOrders();


            return view('clientDashboard' , ['totalProducts' => $totalProducts , 'totalOrders' => $totalOrders]);

        }else {
            return redirect()->to('login');
        }

        // $username = $this->request->getPost('username');

        // print($username);
        // exit();
        
        // $checkUsername = $userModel->queryData($username);

        
    }
}








?>
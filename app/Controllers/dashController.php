<?php 


namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\OrderModel;


class dashController extends BaseController{


    public function dashboard(){
        

        $session = session();

    //     print_r($session->get());
    // exit;

        $role = $session->get('role');

        if ($role == 1) {

            return view('adminDashboard');

        } else if ($role == 2) {

            $productModel = new ProductModel();

            $totalProducts = $productModel->totalproducts();

            $topProducts = $productModel->topProducts();

            $orderModel = new OrderModel();

            $totalOrders = $orderModel->totalOrders();


            return view('clientDashboard' , ['totalProducts' => $totalProducts , 'totalOrders' => $totalOrders,'topProducts' => $topProducts]);

        }else {
            return redirect()->to('login');
        }


        
        // $username = $this->request->getPost('username');

        // print($username);
        // exit();
        
        // $checkUsername = $userModel->queryData($username);

        
    }

    public function logout(){

            $session = session();

            $session->destroy();

            return redirect()->to('/');

        }
}








?>
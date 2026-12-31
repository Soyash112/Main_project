<?php 


namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\AdminProductModel;
use App\Models\AdminOrderModel;
use App\Models\UserModel;

class DashController extends BaseController{


    public function dashboard(){
        

        $session = session();

    //     print_r($session->get());
    // exit;
        $role = $session->get('role');


        if ($role == 1) {

        $adminProductModel = new AdminProductModel();

        $totalProductCount = $adminProductModel->totalProductOrdered();

        if (!is_numeric($totalProductCount)) {
                $totalProductCount = 0;
            }

        $totalProductCount = (int) $totalProductCount;

        
        $AdminOrderModel = new AdminOrderModel();

        $totalOrderCount = $AdminOrderModel->orderCount();

        if(!is_numeric($totalOrderCount)){
            $totalOrderCount = 0;
        }

        $totalOrderCount = (int)$totalOrderCount;

        $userModel = new UserModel();

        $totalClient = $userModel->totalClient();

        if (!is_numeric($totalClient)) {
            $totalClient = 0;
        }

        $totalClient = (int) $totalClient;

        $topClient = $userModel->topClient();


        return view('admin_dashboard', ['totalProductCount' => $totalProductCount , 'totalOrderCount' => $totalOrderCount, 'totalClient' => $totalClient , 'topClient' => $topClient]);


        } else if ($role == 2) {

            $productModel = new ProductModel();

            $totalProducts = $productModel->countOfProducts();

            $topProducts = $productModel->topProducts();

            $orderModel = new OrderModel();

            $totalOrders = $orderModel->totalOrders();


            return view('client_dashboard' , ['countOfProducts' => $totalProducts , 'totalOrders' => $totalOrders,'topProducts' => $topProducts]);

        }else {
            return redirect()->to('login');
        }


        
    }

    public function logout(){

            $session = session();

            $session->destroy();

            return redirect()->to('/');

        }
}








?>
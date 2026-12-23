<?php 


namespace App\Controllers;
use App\Models\UserModel;


class dashController extends BaseController{


    public function dashboard(){
        

        $session = session();

        $role = $session->get('role');

        if ($role == 1) {

            return view('adminDashboard');

        } else if ($role == 2) {

            return view('clientDashboard');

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
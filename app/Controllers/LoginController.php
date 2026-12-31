<?php 

// namespace App\Controllers;
namespace App\Controllers;

use App\Models\UserModel;

class LoginController extends BaseController{
     
    public function login(){
       return view('login');
    }

    public function checkdata(){
        $userModel = new UserModel();

        $username = htmlspecialchars($this->request->getPost('username'));
        $password = htmlspecialchars($this->request->getPost('password'));
        // $role = $this->request->getPost('role');

        $userData = $userModel->clientData($username);

        if($userData){
            if(password_verify($password, $userData['password'])){
                // echo "yes";
                $session = session();
                $session->set([
                    'username' => $userData['username'],
                    'role' => $userData['role'],
                    'first_name' => $userData['first_name'],
                    'last_name' => $userData['last_name']
                ]);
                 return redirect()->to('dashboard');

                
                
                // if($role == 'admin'){

                //     return redirect()->to('adminDashboard');

                // }else if($role == 'client'){

                //     return redirect()->to('clientDashboard');

                // }
            }else{
                echo "Wrong Password";
            }
        }else{
            echo "Invalid user";
        }

    }
}



?>
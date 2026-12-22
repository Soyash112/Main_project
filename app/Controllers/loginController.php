<?php 

// namespace App\Controllers;
namespace App\Controllers;

use App\Models\UserModel;

class loginController extends BaseController{
     
    public function login(){
       return view('login');
    }
}



?>
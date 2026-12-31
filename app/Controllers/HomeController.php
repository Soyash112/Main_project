<?php 

namespace App\Controllers;

use App\Models\UserModel;

class HomeController extends BaseController{
     
    public function homepage(){
       return view('homepage');
    }
}




?>
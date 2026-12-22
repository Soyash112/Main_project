<?php 

namespace App\Controllers;

use App\Models\UserModel;

class homeController extends BaseController{
     
    public function homepage(){
       return view('homepage');
    }
}




?>
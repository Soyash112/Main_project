<?php

namespace App\Controllers;

use App\Models\UserModel;

class signupController extends BaseController
{
    public function signup()
    {
        return view('signup');
    }

    public function details(){
        $userModel = new UserModel();

        $data =[
            'honorific' => 'required',
            'firstname1' => 'required',
            'lastName' => 'required',
            'email' => 'required|valid_email|is_unique[user_details.email]',
            'username' => 'required|is_unique[user_details.username]',
            'password' => 'required|min_length[6]',
        ];

        if(!$this->validate($data)){
            return view('signup', [ 'validation' => $this -> validator]);
        }

        $userModel = new UserModel();

       

        $gettingData = [
            'role' => $this->request->getPost('role'),
            'honorific' => $this->request->getPost('honorific'),
            'firstname1' => $this->request->getPost('firstname1'),
            'lastName' => $this->request->getPost('lastName'),
            'email' => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'password' => hash('sha256',$this->request->getPost('password')),
            ];
        
            $userModel -> insert($gettingData);

            if($gettingData['role'] == 'admin'){
                return redirect() -> to('clientdashboard');
            }else if($gettingData['role'] == 'client'){
                return redirect() -> to('admindashboard');
            }










    }
}
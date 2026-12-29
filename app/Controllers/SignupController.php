<?php

namespace App\Controllers;

use App\Models\UserModel;

class SignupController extends BaseController
{
    public function signup()
    {
        return view('signup');
    }

    public function details(){
        $userModel = new UserModel();

        $data =[
            'role' => 'required',
            'honorific' => 'required',
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required|valid_email|is_unique[user_details.email]',
            'username' => 'required|is_unique[user_details.username]',
            'password' => 'required|min_length[6]',
            'confirmPassword' => 'required|min_length[6]',
            'firstLineAddress' => 'required',
            'secondLineAddress' => 'required',
            'state' => 'required',
            'pincode' => 'required',
        ];

       
        if(!$this->validate($data)){
            return view('signup', [ 'validation' => $this->validator]);
        }

        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirmPassword');

        if($password !== $confirmPassword){
            echo "wrong Password";
            return;
        }
        $newPassword = password_hash($password, PASSWORD_DEFAULT);
        
    
        $gettingData = [
            'role' => $this->request->getPost('role'),
            'honorific' => $this->request->getPost('honorific'),
            'first_name' => $this->request->getPost('firstname'),
            'last_name' => $this->request->getPost('lastname'),
            'email' => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'password' => $newPassword,
            'first_Line_Address' => $this->request->getPost('firstLineAddress'),
            'second_Line_Address' => $this->request->getPost('secondLineAddress'),
            'State' => $this->request->getPost('state'),
            'pincode' => $this->request->getPost('pincode'),
            
            ];
        
            if($userModel -> insert_data($gettingData)){

            $session = session();
                $session->set([
                    'username' => $gettingData['username'],
                    'role' => $gettingData['role'],
                    'first_name' => $gettingData['first_name'],
                    'last_name' => $gettingData['last_name']
                ]);
                 return redirect()->to('dashboard');
            // echo "Data inserted successfully" ;
            }else{
                echo "Invalid Data";
            }









    }
}
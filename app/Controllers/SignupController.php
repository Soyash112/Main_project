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

        $rules =[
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

       
        if(!$this->validate($rules)){
            return view('signup', [ 'validation' => $this->validator]);
        }

        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirmPassword');

        if($password !== $confirmPassword){
            echo "wrong Password";
            return;
        }
        $newPassword = password_hash($password, PASSWORD_DEFAULT);
        
    
        $signupData = [
            'role' => htmlspecialchars($this->request->getPost('role')),
            'honorific' => htmlspecialchars($this->request->getPost('honorific')),
            'first_name' => htmlspecialchars($this->request->getPost('firstname')),
            'last_name' => htmlspecialchars($this->request->getPost('lastname')),
            'email' => htmlspecialchars($this->request->getPost('email')),
            'username' => htmlspecialchars($this->request->getPost('username')),
            'password' => $newPassword,
            'first_Line_Address' => htmlspecialchars($this->request->getPost('firstLineAddress')),
            'second_Line_Address' => htmlspecialchars($this->request->getPost('secondLineAddress')),
            'State' => htmlspecialchars($this->request->getPost('state')),
            'pincode' => htmlspecialchars($this->request->getPost('pincode')),
            
            ];
        
            if($userModel -> insertData($signupData)){

            $session = session();
                $session->set([
                    'username' => $signupData['username'],
                    'role' => $signupData['role'],
                    'first_name' => $signupData['first_name'],
                    'last_name' => $signupData['last_name']
                ]);
                 return redirect()->to('dashboard');
            // echo "Data inserted successfully" ;
            }else{
                echo "Invalid Data";
            }









    }
}
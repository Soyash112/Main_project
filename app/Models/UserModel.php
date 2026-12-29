<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user_details';

    protected $allowedFields = ['role','honorific','first_name','last_name','email','username','password','first_Line_Address','second_Line_Address','State','pincode',];
    public function insert_data($gettingData){
    
    return $this->insert( $gettingData);
    }

    public function clientData($username){
        return $this->select('role, id, honorific, first_name, last_name, email, username, password, first_line_address, second_line_address, State, pincode, created_at, updated_at, is_deleted')->where('username', $username)->first();
    }









    
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user_details';

    protected $allowedFields = [
        'role',
        'honorific',
        'first_name',
        'last_name',
        'email',
        'username',
        'password',
        'first_Line_Address',
        'second_Line_Address',
        'State',
        'pincode',
    ];
    public function insert_user($gettingData){
    
    return $this->insert( $gettingData);
    }

    public function queryData($username){
        return $this->where('username', $username)->first();
    }

    







    
}
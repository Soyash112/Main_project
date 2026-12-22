<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user_details';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'honorific',
        'first_name',
        'last_name',
        'email',
        'username',
        'password'
    ];
}
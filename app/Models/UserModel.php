<?php

namespace App\Models;
use CodeIgniter\Model;

class CartModel extends Model
{

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'user_name',
        'user_email',
        'user_password',
    ];
}


?>
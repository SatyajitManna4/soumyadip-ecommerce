<?php

namespace App\Models;
use CodeIgniter\Model;

class CartModel extends Model
{

    protected $table = 'cart_items';
    protected $primaryKey = 'cart_id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'user_id',
        'product_id',
        'quantity',
    ];
}


?>
<?php

namespace App\Models;
use CodeIgniter\Model;

class CartModel extends Model
{

    protected $table = 'products';
    protected $primaryKey = 'product_id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'product_name',
        'product_price',
    ];
}


?>
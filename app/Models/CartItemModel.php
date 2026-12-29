<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table = 'cart_items';
    protected $primaryKey = 'cart_id';
    protected $allowedFields = ['user_id', 'product_id', 'quantity'];

    // Fetch joined cart items with product details for a logged-in user
    public function getUserCart(int $userId): array
    {
        return $this->select('cart_items.cart_id, cart_items.product_id, cart_items.quantity, products.product_name, products.product_price')
            ->join('products', 'products.product_id = cart_items.product_id')
            ->where('cart_items.user_id', $userId)
            ->findAll();
    }
}

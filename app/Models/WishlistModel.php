<?php

namespace App\Models;

use CodeIgniter\Model;

class WishlistModel extends Model
{
    protected $table            = 'wishlists';
    protected $primaryKey       = 'wishlist_id';
    protected $allowedFields    = ['user_id', 'product_id'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';

    
    public function getUserWishlist($userId)
    {
        return $this->select('wishlists.wishlist_id, wishlists.created_at, products.*')
                    ->join('products', 'products.product_id = wishlists.product_id')
                    ->where('wishlists.user_id', $userId)
                    ->orderBy('wishlists.created_at', 'DESC')
                    ->findAll();
    }

    
    public function getWishlistedProductIds($userId)
    {
        return $this->where('user_id', $userId)
                    ->findColumn('product_id') ?? [];
    }
}

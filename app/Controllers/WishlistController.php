<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\WishlistModel;
use App\Models\CartItemModel; 

class WishlistController extends BaseController
{
    protected $wishlistModel;
    protected $cartModel;

    public function __construct()
    {
        $this->wishlistModel = new WishlistModel();
        $this->cartModel     = new CartItemModel();
    }

    
    public function index()
    {
        $userId = session()->get('user_id');

        $data['wishlistItems'] = $this->wishlistModel->getUserWishlist($userId);

        return view('wishlist', $data);
    }

    
    public function toggle($productId)
    {
        $userId = session()->get('user_id');

        $existing = $this->wishlistModel->where([
            'user_id'    => $userId,
            'product_id' => $productId,
        ])->first();

        if ($existing) {
            $this->wishlistModel->delete($existing['wishlist_id']);
            return redirect()->back()->with('success', 'Removed from your wishlist.');
        }

        $this->wishlistModel->insert([
            'user_id'    => $userId,
            'product_id' => $productId,
        ]);

        return redirect()->back()->with('success', 'Added to your wishlist!');
    }

   
    public function moveToCart($productId)
    {
        $userId = session()->get('user_id');

        
        $cartItem = $this->cartModel->where([
            'user_id'    => $userId,
            'product_id' => $productId,
        ])->first();

        if ($cartItem) {
            
            $cartPrimaryKey = $cartItem['cart_id'] ?? $cartItem['cart_item_id'] ?? $cartItem['id'];

            $this->cartModel->update($cartPrimaryKey, [
                'quantity' => $cartItem['quantity'] + 1,
            ]);
        } else {
            $this->cartModel->insert([
                'user_id'    => $userId,
                'product_id' => $productId,
                'quantity'   => 1,
            ]);
        }

        
        $this->wishlistModel->where([
            'user_id'    => $userId,
            'product_id' => $productId,
        ])->delete();

        return redirect()->to('/wishlist')->with('success', 'Item moved to your cart!');
    }
}

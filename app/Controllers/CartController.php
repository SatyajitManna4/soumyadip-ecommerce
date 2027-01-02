<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartItemModel;



class CartController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            $cartModel = new CartItemModel();
            $cartItems = $cartModel->getUserCart((int) session()->get('user_id'));
        } else {
            $cartItems = session()->get('cart') ?? [];
        }

        $cartCount = 0;
        foreach ($cartItems as $item) {
            $qty = is_array($item) ? ($item['quantity'] ?? 1) : ($item->quantity ?? 1);
            $cartCount += (int) $qty;
        }

        return view('cart', [
            'cartItems' => $cartItems,
            'cartCount' => $cartCount,
        ]);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $quantity  = max(1, (int) ($this->request->getPost('quantity') ?? 1));

        $productModel = new ProductModel();
        $product      = $productModel->find($productId);

        if (!$product) {
            return $this->sendResponse('Product not found.', false);
        }

        if (session()->get('isLoggedIn')) {
            $userId    = (int) session()->get('user_id');
            $cartModel = new CartItemModel();

            $existing = $cartModel->where([
                'user_id'    => $userId,
                'product_id' => $productId,
            ])->first();

            if ($existing) {
                $cartModel->update($existing['cart_id'], [
                    'quantity' => $existing['quantity'] + $quantity,
                ]);
            } else {
                $cartModel->insert([
                    'user_id'    => $userId,
                    'product_id' => $productId,
                    'quantity'   => $quantity,
                ]);
            }
        } else {
            $sessionCart = session()->get('cart') ?? [];

            if (isset($sessionCart[$productId])) {
                $sessionCart[$productId]['quantity'] += $quantity;
            } else {
                $sessionCart[$productId] = [
                    'product_id'    => $product['product_id'],
                    'product_name'  => $product['product_name'],
                    'product_price' => $product['product_price'],
                    'product_image' => $product['product_image'] ?? '',
                    'quantity'      => $quantity,
                ];
            }

            session()->set('cart', $sessionCart);
        }

        return $this->sendResponse('Item added to cart!');
    }

    public function update()
    {
         $productId = (int) $this->request->getPost('product_id');
        $quantity  = (int) $this->request->getPost('quantity');

        if ($quantity <= 0) {
            return $this->remove($productId);
        }

        if (session()->get('isLoggedIn')) {
            $cartModel = new CartItemModel();
            $existing = $cartModel->where([
                'user_id'    => (int) session()->get('user_id'),
                'product_id' => $productId,
            ])->first();

            if ($existing) {
                $cartModel->update($existing['cart_id'], ['quantity' => $quantity]);
            }
        } else {
            $sessionCart = session()->get('cart') ?? [];
            if (isset($sessionCart[$productId])) {
                $sessionCart[$productId]['quantity'] = $quantity;
                session()->set('cart', $sessionCart);
            }
        }

        return $this->sendResponse('Cart updated.');    
        }

    public function remove($productId)
    {
        if (session()->get('isLoggedIn')) {
        $cartModel = new CartItemModel();
        $cartModel->where([
            'user_id'    => (int) session()->get('user_id'),
            'product_id' => (int) $productId,
        ])->delete();
    } else {
        $sessionCart = session()->get('cart') ?? [];
        unset($sessionCart[(int) $productId]);
        session()->set('cart', $sessionCart);
    }

    return $this->sendResponse('Item removed from cart.');
    }

    private function sendResponse(string $message, bool $success = true)
    {
        if ($this->request->isAJAX()) {
            return $this->response
                ->setHeader('X-CSRF-TOKEN', csrf_hash())
                ->setJSON([
                    'status'     => $success ? 'success' : 'error',
                    'message'    => $message,
                    'csrf_token' => csrf_token(),
                    'csrf_hash'  => csrf_hash(),
                ]);
        }

        return redirect()->back()->with($success ? 'success' : 'error', $message);

    }
}

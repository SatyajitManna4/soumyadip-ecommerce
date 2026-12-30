<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CartItemModel;

class LoginController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('login');
    }

    public function authenticate()
    {
        $rules = [
            'user_email' => 'required|valid_email',
            'user_password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $email = $this->request->getPost('user_email');
        $password = $this->request->getPost('user_password');

        $userModel = new UserModel();
        $user = $userModel->where('user_email', $email)->first();

        if ($user && password_verify($password, $user['user_password'])) {

            session()->set([
                'isLoggedIn' => true,
                'user_id' => $user['user_id'],
                'user_name' => $user['user_name'],
                'user_email' => $user['user_email'],
            ]);


            $this->syncSessionCartToDatabase((int) $user['user_id']);

            return redirect()->to('/cart')->with('success', 'Logged in! Your cart items have been saved to your account.');
        }

        return redirect()->back()->with('error', 'Invalid email or password.');
    }

    public function register()
    {
        return view('register');
    }

    public function storeUser()
    {

        $rules = [
            'user_name' => 'required|min_length[3]|max_length[100]',
            'user_email' => 'required|valid_email|max_length[150]|is_unique[users.user_email]',
            'user_password' => 'required|min_length[6]|max_length[255]',

        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        $userName = $this->request->getPost('user_name');
        $userEmail = $this->request->getPost('user_email');
        $password = $this->request->getPost('user_password');


        if ($userModel->where('user_email', $userEmail)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email is already registered. Please log in.');
        }

        $userId = $userModel->insert([
            'user_name' => $userName,
            'user_email' => $userEmail,
            'user_password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        if (!$userId) {
            return redirect()->back()->withInput()->with('error', 'Registration failed. Email may already exist.');
        }

        session()->regenerate();

        session()->set([
            'isLoggedIn' => true,
            'user_id' => $userId,
            'user_name' => $userName,
            'user_email' => $userEmail,
        ]);

        $this->syncSessionCartToDatabase((int) $userId);

        return redirect()->to('/cart')->with('success', 'Account created and cart synced!');
    }

    private function syncSessionCartToDatabase(int $userId): void
    {
        $sessionCart = session()->get('cart');

        if (empty($sessionCart)) {
            return;
        }

        $cartModel = new CartItemModel();

        foreach ($sessionCart as $productId => $item) {
            $existing = $cartModel->where([
                'user_id' => $userId,
                'product_id' => $productId
            ])->first();

            if ($existing) {
                $cartModel->update($existing['cart_id'], [
                    'quantity' => $existing['quantity'] + $item['quantity']
                ]);
            } else {
                $cartModel->insert([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $item['quantity']
                ]);
            }
        }


        session()->remove('cart');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}

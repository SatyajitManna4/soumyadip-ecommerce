<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['product_name' => 'Wireless Mouse', 'product_price' => 599.00],
            ['product_name' => 'Mechanical Keyboard', 'product_price' => 2499.00],
            ['product_name' => 'USB-C Hub', 'product_price' => 1299.00],
            ['product_name' => 'Laptop Stand', 'product_price' => 899.00],
            ['product_name' => 'Noise Cancelling Headphones', 'product_price' => 3999.00],
            ['product_name' => '1080p HD Webcam', 'product_price' => 1799.00],
            ['product_name' => '27-inch IPS Monitor', 'product_price' => 14499.00],
            ['product_name' => '1TB External SSD', 'product_price' => 6499.00],
            ['product_name' => 'Laptop Backpack', 'product_price' => 1199.00],
            ['product_name' => 'RGB Desk Mat', 'product_price' => 699.00],
            ['product_name' => '65W GaN Fast Charger', 'product_price' => 1599.00],
            ['product_name' => 'Bluetooth Desktop Speakers', 'product_price' => 2199.00],
        ];

        $this->db->table('products')->insertBatch($products);
    }
}

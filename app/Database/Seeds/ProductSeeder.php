<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'product_name' => 'Wireless Mouse',
                'product_price' => 599.00,
                'product_description' => 'Ergonomic 2.4GHz wireless mouse with silent clicks and adjustable DPI.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/shopsy-mouse/h/j/y/wm118-optical-mouse-dell-enriched-transparent-original-imahbzgusjvfnmag.png?q=90',
            ],

            [
                'product_name' => 'Mechanical Keyboard',
                'product_price' => 2499.00,
                'product_description' => 'Compact TKL mechanical keyboard with tactile switches and white backlight.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/keyboard/gaming-keyboard/y/v/y/katana-x2-mechanical-evofox-original-imahdtfgjev35qvb.jpeg?q=90',
            ],

            [
                'product_name' => 'USB-C Hub',
                'product_price' => 1299.00,
                'product_description' => '7-in-1 aluminum USB-C adapter with 4K HDMI, USB 3.0, and SD card reader.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/usb-gadget/q/b/9/usb-3-0-usb-2-0-sd-tf-card-reader-usb-c-hub-for-macbook-windows-original-imahzygwxez2y4gp.jpeg?q=90',
            ],

            [
                'product_name' => 'Laptop Stand',
                'product_price' => 899.00,
                'product_description' => 'Foldable aluminum laptop riser for better posture and airflow.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/minutes_enrichment_original/-enriched-transparent-2-original-LASGRV7PUPGZMPY3_0.png?q=90',
            ],

            [
                'product_name' => 'Noise Cancelling Headphones',
                'product_price' => 3999.00,
                'product_description' => 'Over-ear wireless headphones with active noise cancellation and 30h battery.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/shopsy-headphone/u/0/h/bluetooth-yes-t2-earbuds-truesound-pro-bluetooth-headset-with-original-imahfmmfch68g9gg.jpeg?q=90',
            ],

            [
                'product_name' => '1080p HD Webcam',
                'product_price' => 1799.00,
                'product_description' => 'Full HD webcam with built-in dual stereo microphones and privacy cover.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/webcam/n/q/j/brio-500-logitech-original-imah69yjp5dfgytd.jpeg?q=90',
            ],

            [
                'product_name' => '27-inch IPS Monitor',
                'product_price' => 14499.00,
                'product_description' => 'Foldable aluminum laptop riser for better posture and airflow.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/monitor/0/z/t/-original-imahs3zdsnnsqutk.jpeg?q=90',
            ],

            [
                'product_name' => '1TB External SSD',
                'product_price' => 6499.00,
                'product_description' => 'Pocket-sized NVMe external SSD with up to 1050MB/s read speeds.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/external-hard-drive/j/l/6/-enriched-transparent-original-imahfh6mevg34r3v.png?q=90',
            ],

            [
                'product_name' => 'Laptop Backpack',
                'product_price' => 1199.00,
                'product_description' => 'Water-resistant travel backpack with padded 15.6-inch laptop compartment.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/backpack/d/1/u/-original-imahrwbhugh3kjrm.jpeg?q=90',
            ],

            [
                'product_name' => 'RGB Desk Mat',
                'product_price' => 699.00,
                'product_description' => 'Extended micro-textured gaming desk pad with 10 lighting modes',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/mousepad/c/h/n/80-30-cm-gaming-mouse-pad-extra-large-extended-soft-mouse-pad-14-original-imahyp2ch7khaeyc.jpeg?q=90',
            ],

            [
                'product_name' => '65W GaN Fast Charger',
                'product_price' => 1599.00,
                'product_description' => '3-port GaN wall charger capable of fast-charging laptops and phones simultaneously.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/battery-charger/u/u/d/65w-vooc-flash-dart-wrap-6-5a-adapter-compatible-for-oneplus-original-imahphhvpfv26jcu.jpeg?q=90',
            ],

            [
                'product_name' => 'Bluetooth Desktop Speakers',
                'product_price' => 2199.00,
                'product_description' => 'Dual stereo desktop speakers with deep bass and Bluetooth 5.3 + AUX input.',
                'product_image' => 'https://rukminim1.flixcart.com/image/1536/1536/xif0q/speaker/home-audio-speaker/3/4/2/sp65-shahenshah-ubon-original-imahjynhxj2fdzju.jpeg?q=90',
            ],
        ];

        $this->db->table('products')->insertBatch($products);
    }
}

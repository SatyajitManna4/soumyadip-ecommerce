<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Createcartitems extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'cart_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],

            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],

            'product_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],

            'quantity' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 1
            ],


        ]);
        $this->forge->addPrimaryKey('cart_id');
        $this->forge->addForeignKey('user_id', 'users', 'user_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'product_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('cart_items');
    }

    public function down()
    {
        //
    }
}

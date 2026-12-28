<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Createproducts extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'product_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'product_name' => [
                'type' => 'VARCHAR',
                'constraint' => 150
            ],

            'product_price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2'
            ],


        ]);
        $this->forge->addPrimaryKey('product_id');
        $this->forge->createTable('products');

    }

    public function down()
    {
        //
    }
}

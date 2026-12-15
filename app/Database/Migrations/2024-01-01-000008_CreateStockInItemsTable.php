<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateStockInItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
<<<<<<< Updated upstream
            'id'          => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'stock_in_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'product_id'  => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'quantity'    => ['type'=>'INT','constraint'=>11],
            'created_at'  => ['type'=>'DATETIME','null'=>true],
=======
            'id'             => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'stock_in_id'    => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'product_id'     => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'quantity'       => ['type'=>'INT','constraint'=>11],
            'purchase_price' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'created_at'     => ['type'=>'DATETIME','null'=>true],
>>>>>>> Stashed changes
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('stock_in_id');
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('stock_in_id','stock_ins','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('product_id','products','id','RESTRICT','CASCADE');
        $this->forge->createTable('stock_in_items');
    }
    public function down() { $this->forge->dropTable('stock_in_items'); }
<<<<<<< Updated upstream
}
=======
}
>>>>>>> Stashed changes

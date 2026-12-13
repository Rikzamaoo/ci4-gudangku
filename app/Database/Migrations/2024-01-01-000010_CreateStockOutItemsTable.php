<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateStockOutItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'stock_out_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'product_id'   => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'quantity'     => ['type'=>'INT','constraint'=>11],
            'created_at'   => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('stock_out_id');
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('stock_out_id','stock_outs','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('product_id','products','id','RESTRICT','CASCADE');
        $this->forge->createTable('stock_out_items');
    }
    public function down() { $this->forge->dropTable('stock_out_items'); }
}
<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateStockMovementsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'product_id'     => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'movement_type'  => ['type'=>'ENUM','constraint'=>"'in','out','reversal_in','reversal_out','opening'"],
            'quantity'       => ['type'=>'INT','constraint'=>11],
            'balance_after'  => ['type'=>'INT','constraint'=>11],
            'reference_type' => ['type'=>'VARCHAR','constraint'=>50],
            'reference_id'   => ['type'=>'INT','constraint'=>11],
            'user_id'        => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'notes'          => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_at'     => ['type'=>'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addKey('created_at');
        $this->forge->addKey(['reference_type','reference_id']);
        $this->forge->addForeignKey('product_id','products','id','RESTRICT','CASCADE');
        $this->forge->addForeignKey('user_id','users','id','RESTRICT','CASCADE');
        $this->forge->createTable('stock_movements');
    }
    public function down() { $this->forge->dropTable('stock_movements'); }
}
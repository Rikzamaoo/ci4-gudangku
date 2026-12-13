<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateStockInsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                 => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'transaction_number' => ['type'=>'VARCHAR','constraint'=>30],
            'type'               => ['type'=>'ENUM','constraint'=>"'receipt','opening_balance','reversal'",'default'=>'receipt'],
            'supplier_id'        => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'transaction_date'   => ['type'=>'DATE'],
            'notes'              => ['type'=>'TEXT','null'=>true],
            'user_id'            => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'status'             => ['type'=>'ENUM','constraint'=>"'posted','reversed'",'default'=>'posted'],
            'reversal_of_id'     => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'created_at'         => ['type'=>'DATETIME','null'=>true],
            'updated_at'         => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('transaction_number');
        $this->forge->addKey('transaction_date');
        $this->forge->addForeignKey('supplier_id','suppliers','id','RESTRICT','CASCADE');
        $this->forge->addForeignKey('user_id','users','id','RESTRICT','CASCADE');
        $this->forge->createTable('stock_ins');
    }
    public function down() { $this->forge->dropTable('stock_ins'); }
}
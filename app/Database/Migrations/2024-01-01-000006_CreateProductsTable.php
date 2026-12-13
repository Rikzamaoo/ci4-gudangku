<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'code'           => ['type'=>'VARCHAR','constraint'=>50],
            'name'           => ['type'=>'VARCHAR','constraint'=>150],
            'category_id'    => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'unit_id'        => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'purchase_price' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'stock'          => ['type'=>'INT','constraint'=>11,'default'=>0],
            'stock_minimum'  => ['type'=>'INT','constraint'=>11,'default'=>0],
            'description'    => ['type'=>'TEXT','null'=>true],
            'photo'          => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'is_active'      => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at'     => ['type'=>'DATETIME','null'=>true],
            'updated_at'     => ['type'=>'DATETIME','null'=>true],
            'deleted_at'     => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('name');
        $this->forge->addKey('category_id');
        $this->forge->addKey('is_active');
        $this->forge->addForeignKey('category_id','categories','id','RESTRICT','CASCADE');
        $this->forge->addForeignKey('unit_id','units','id','RESTRICT','CASCADE');
        $this->forge->createTable('products');
    }
    public function down() { $this->forge->dropTable('products'); }
}
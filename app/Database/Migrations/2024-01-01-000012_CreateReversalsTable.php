<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateReversalsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'original_type' => ['type'=>'ENUM','constraint'=>"'stock_in','stock_out'"],
            'original_id'   => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'reason'        => ['type'=>'TEXT'],
            'user_id'       => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'created_at'    => ['type'=>'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['original_type','original_id']);
        $this->forge->addForeignKey('user_id','users','id','RESTRICT','CASCADE');
        $this->forge->createTable('reversals');
    }
    public function down() { $this->forge->dropTable('reversals'); }
}
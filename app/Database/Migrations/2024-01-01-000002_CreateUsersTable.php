<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'role_id'       => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'name'          => ['type'=>'VARCHAR','constraint'=>100],
            'username'      => ['type'=>'VARCHAR','constraint'=>50],
            'email'         => ['type'=>'VARCHAR','constraint'=>100],
            'password_hash' => ['type'=>'VARCHAR','constraint'=>255],
            'is_active'     => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'last_login_at' => ['type'=>'DATETIME','null'=>true],
            'created_at'    => ['type'=>'DATETIME','null'=>true],
            'updated_at'    => ['type'=>'DATETIME','null'=>true],
            'deleted_at'    => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->addUniqueKey('email');
        $this->forge->addKey('role_id');
        $this->forge->addForeignKey('role_id','roles','id','RESTRICT','CASCADE');
        $this->forge->createTable('users');
    }
    public function down() { $this->forge->dropTable('users'); }
}
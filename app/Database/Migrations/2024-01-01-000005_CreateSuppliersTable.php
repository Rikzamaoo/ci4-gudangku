<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateSuppliersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
<<<<<<< Updated upstream
            'code'         => ['type'=>'VARCHAR','constraint'=>30],
=======
            'code'         => ['type'=>'VARCHAR','constraint'=>20],
>>>>>>> Stashed changes
            'name'         => ['type'=>'VARCHAR','constraint'=>150],
            'contact_name' => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'phone'        => ['type'=>'VARCHAR','constraint'=>30,'null'=>true],
            'email'        => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'address'      => ['type'=>'TEXT','null'=>true],
            'notes'        => ['type'=>'TEXT','null'=>true],
            'is_active'    => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at'   => ['type'=>'DATETIME','null'=>true],
            'updated_at'   => ['type'=>'DATETIME','null'=>true],
            'deleted_at'   => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
<<<<<<< Updated upstream
        $this->forge->addKey('name');
        $this->forge->addKey('is_active');
        $this->forge->createTable('suppliers');
    }
    public function down() { $this->forge->dropTable('suppliers'); }
}
=======
        $this->forge->createTable('suppliers');
    }
    public function down() { $this->forge->dropTable('suppliers'); }
}
>>>>>>> Stashed changes

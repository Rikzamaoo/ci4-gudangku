<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateUnitsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
<<<<<<< Updated upstream
            'id'          => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'code'        => ['type'=>'VARCHAR','constraint'=>20],
            'name'        => ['type'=>'VARCHAR','constraint'=>100],
            'description' => ['type'=>'TEXT','null'=>true],
            'is_active'   => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at'  => ['type'=>'DATETIME','null'=>true],
            'updated_at'  => ['type'=>'DATETIME','null'=>true],
            'deleted_at'  => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('is_active');
        $this->forge->createTable('units');
    }
    public function down() { $this->forge->dropTable('units'); }
}
=======
            'id'         => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'code'       => ['type'=>'VARCHAR','constraint'=>20],
            'name'       => ['type'=>'VARCHAR','constraint'=>50],
            'is_active'  => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
            'deleted_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('units');
    }
    public function down() { $this->forge->dropTable('units'); }
}
>>>>>>> Stashed changes

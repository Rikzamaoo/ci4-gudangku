<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('roles')->insertBatch([
            ['name'=>'admin',   'description'=>'Administrator penuh', 'created_at'=>$now],
            ['name'=>'petugas', 'description'=>'Petugas gudang',       'created_at'=>$now],
        ]);
    }
}
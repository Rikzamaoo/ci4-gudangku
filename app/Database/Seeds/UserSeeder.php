<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $adminRole = $this->db->table('roles')->where('name','admin')->get()->getRow();
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insert([
            'role_id'       => $adminRole->id,
            'name'          => 'Administrator',
            'username'      => 'admin',
            'email'         => 'admin@gudangku.local',
            'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'is_active'     => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        $petugasRole = $this->db->table('roles')->where('name','petugas')->get()->getRow();
        $this->db->table('users')->insert([
            'role_id'       => $petugasRole->id,
            'name'          => 'Petugas Gudang',
            'username'      => 'petugas',
            'email'         => 'petugas@gudangku.local',
            'password_hash' => password_hash('Petugas123!', PASSWORD_DEFAULT),
            'is_active'     => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
    }
}
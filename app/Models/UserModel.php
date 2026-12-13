<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['role_id','name','username','email','password_hash','is_active','last_login_at'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    public function findByLogin(string $login)
    {
        return $this->select('users.*, roles.name as role_name')
            ->join('roles','roles.id = users.role_id')
            ->where('users.is_active', 1)
            ->groupStart()
                ->where('users.username', $login)
                ->orWhere('users.email', $login)
            ->groupEnd()
            ->first();
    }
}
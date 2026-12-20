<?php

namespace App\Models;

use App\Libraries\InventoryConstants;
use CodeIgniter\Model;

class UserModel extends Model
{
    public const ROLE_ADMIN   = InventoryConstants::ROLE_ADMIN;
    public const ROLE_PETUGAS = InventoryConstants::ROLE_PETUGAS;

    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['role_id', 'name', 'username', 'email', 'password_hash', 'is_active', 'last_login_at'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    public function findByLogin(string $login): ?array
    {
        $row = $this->select('users.*, roles.name as role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.is_active', InventoryConstants::STATUS_ACTIVE)
            ->groupStart()
                ->where('users.username', $login)
                ->orWhere('users.email', $login)
            ->groupEnd()
            ->first();

        return is_array($row) ? $row : null;
    }

    public function findWithRole(int $id): ?array
    {
        $row = $this->select('users.*, roles.name as role_name, roles.description as role_description')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('users.id', $id)
            ->first();

        return is_array($row) ? $row : null;
    }

    /**
     * Ambil daftar pengguna terpaginasi dengan pencarian dan filter role/status.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getUsersWithFilters(?string $keyword = null, ?string $roleFilter = null, ?string $statusFilter = null): array
    {
        $builder = $this->select('users.id, users.role_id, users.name, users.username, users.email, users.is_active, users.last_login_at, users.created_at, roles.name as role_name')
            ->join('roles', 'roles.id = users.role_id', 'left');

        if ($keyword !== null && trim($keyword) !== '') {
            $term = trim($keyword);
            $builder->groupStart()
                ->like('users.name', $term)
                ->orLike('users.username', $term)
                ->orLike('users.email', $term)
                ->groupEnd();
        }

        if ($roleFilter !== null && $roleFilter !== '') {
            $builder->where('roles.name', $roleFilter);
        }

        if ($statusFilter === '1' || $statusFilter === '0') {
            $builder->where('users.is_active', (int) $statusFilter);
        }

        return $builder->orderBy('users.id', 'DESC')->paginate(10, 'default');
    }

    public function countActiveAdmins(?int $excludeUserId = null): int
    {
        $builder = $this->db->table($this->table . ' u')
            ->join($this->db->prefixTable('roles') . ' r', 'r.id = u.role_id', 'inner')
            ->where('r.name', self::ROLE_ADMIN)
            ->where('u.is_active', InventoryConstants::STATUS_ACTIVE)
            ->where('u.deleted_at', null);

        if ($excludeUserId !== null) {
            $builder->where('u.id !=', $excludeUserId);
        }

        return (int) $builder->countAllResults();
    }
}

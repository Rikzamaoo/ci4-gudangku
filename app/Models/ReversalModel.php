<?php

namespace App\Models;

use CodeIgniter\Model;

class ReversalModel extends Model
{
    public const ORIGINAL_STOCK_IN  = 'stock_in';
    public const ORIGINAL_STOCK_OUT = 'stock_out';

    protected $table            = 'reversals';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['original_type', 'original_id', 'reason', 'user_id', 'created_at'];
    protected $useTimestamps    = false;

    public function findByOriginal(string $originalType, int $originalId): ?array
    {
        $row = $this->select('reversals.*, users.name as user_name')
            ->join('users', 'users.id = reversals.user_id', 'left')
            ->where('reversals.original_type', $originalType)
            ->where('reversals.original_id', $originalId)
            ->first();

        return is_array($row) ? $row : null;
    }
}

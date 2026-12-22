<?php

namespace App\Models;

use App\Libraries\InventoryConstants;
use CodeIgniter\Model;

class StockMovementModel extends Model
{
    public const TYPE_IN             = InventoryConstants::MOVEMENT_IN;
    public const TYPE_OUT            = InventoryConstants::MOVEMENT_OUT;
    public const TYPE_REVERSAL_IN    = InventoryConstants::MOVEMENT_REVERSAL_IN;
    public const TYPE_REVERSAL_OUT   = InventoryConstants::MOVEMENT_REVERSAL_OUT;
    public const TYPE_OPENING        = InventoryConstants::MOVEMENT_OPENING;
    public const TYPE_ADJUSTMENT_IN  = InventoryConstants::MOVEMENT_ADJUSTMENT_IN;
    public const TYPE_ADJUSTMENT_OUT = InventoryConstants::MOVEMENT_ADJUSTMENT_OUT;

    protected $table            = 'stock_movements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'product_id',
        'movement_type',
        'quantity',
        'balance_after',
        'reference_type',
        'reference_id',
        'user_id',
        'notes',
        'created_at',
    ];
    protected $useTimestamps    = false;

    protected function buildFilteredHistoryQuery(
        ?int $productId = null,
        ?string $movementType = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?string $search = null
    ): self {
        $builder = $this->select('stock_movements.*, products.code as product_code, products.name as product_name, units.code as unit_code, users.name as user_name')
            ->join('products', 'products.id = stock_movements.product_id', 'left')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->join('users', 'users.id = stock_movements.user_id', 'left');

        if ($productId !== null && $productId > 0) {
            $builder->where('stock_movements.product_id', $productId);
        }

        if ($movementType !== null && $movementType !== '') {
            $builder->where('stock_movements.movement_type', $movementType);
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $builder->where('stock_movements.created_at >=', $dateFrom . ' 00:00:00');
        }

        if ($dateTo !== null && $dateTo !== '') {
            $builder->where('stock_movements.created_at <=', $dateTo . ' 23:59:59');
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $builder->groupStart()
                ->like('products.code', $term)
                ->orLike('products.name', $term)
                ->orLike('stock_movements.notes', $term)
                ->groupEnd();
        }

        return $builder;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredHistory(
        ?int $productId = null,
        ?string $movementType = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?string $search = null,
        int $perPage = 15
    ): array {
        return $this->buildFilteredHistoryQuery($productId, $movementType, $dateFrom, $dateTo, $search)
            ->orderBy('stock_movements.id', 'DESC')
            ->paginate($perPage, 'default');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAllFilteredHistory(
        ?int $productId = null,
        ?string $movementType = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?string $search = null,
        int $limit = 5000
    ): array {
        // shortcut: batasi 5.000 baris per export, tingkatkan ke chunked streaming jika log audit > 50.000 baris
        return $this->buildFilteredHistoryQuery($productId, $movementType, $dateFrom, $dateTo, $search)
            ->orderBy('stock_movements.id', 'DESC')
            ->findAll($limit);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getRecentByProduct(int $productId, int $limit = 10): array
    {
        return $this->select('stock_movements.*, users.name as user_name')
            ->join('users', 'users.id = stock_movements.user_id', 'left')
            ->where('stock_movements.product_id', $productId)
            ->orderBy('stock_movements.id', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}

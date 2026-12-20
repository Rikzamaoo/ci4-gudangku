<?php

namespace App\Models;

use CodeIgniter\Model;

class StockAdjustmentModel extends Model
{
    protected $table            = 'stock_adjustments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'adjustment_number',
        'product_id',
        'adjustment_date',
        'system_stock',
        'actual_stock',
        'difference',
        'reason',
        'user_id',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function generateAdjustmentNumber(?string $date = null): string
    {
        $ymd    = $date ? date('Ymd', strtotime($date)) : date('Ymd');
        $prefix = 'ADJ-' . $ymd . '-';

        $last = $this->select('adjustment_number')
            ->like('adjustment_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $nextSeq = 1;
        if (is_array($last) && ! empty($last['adjustment_number'])) {
            $parts   = explode('-', $last['adjustment_number']);
            $lastSeq = (int) end($parts);
            $nextSeq = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredList(?string $search = null, ?string $dateFrom = null, ?string $dateTo = null, int $perPage = 10): array
    {
        $builder = $this->select('stock_adjustments.*, products.code as product_code, products.name as product_name, units.code as unit_code, users.name as user_name')
            ->join('products', 'products.id = stock_adjustments.product_id', 'left')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->join('users', 'users.id = stock_adjustments.user_id', 'left');

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $builder->groupStart()
                ->like('stock_adjustments.adjustment_number', $term)
                ->orLike('products.code', $term)
                ->orLike('products.name', $term)
                ->orLike('stock_adjustments.reason', $term)
                ->groupEnd();
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $builder->where('stock_adjustments.adjustment_date >=', $dateFrom);
        }

        if ($dateTo !== null && $dateTo !== '') {
            $builder->where('stock_adjustments.adjustment_date <=', $dateTo);
        }

        return $builder->orderBy('stock_adjustments.id', 'DESC')->paginate($perPage, 'default');
    }
}

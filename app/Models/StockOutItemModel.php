<?php

namespace App\Models;

use CodeIgniter\Model;

class StockOutItemModel extends Model
{
    protected $table            = 'stock_out_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['stock_out_id', 'product_id', 'quantity', 'created_at'];
    protected $useTimestamps    = false;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getByStockOutId(int $stockOutId): array
    {
        return $this->select('stock_out_items.*, products.code as product_code, products.name as product_name, units.code as unit_code, units.name as unit_name')
            ->join('products', 'products.id = stock_out_items.product_id', 'left')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->where('stock_out_items.stock_out_id', $stockOutId)
            ->orderBy('stock_out_items.id', 'ASC')
            ->findAll();
    }
}

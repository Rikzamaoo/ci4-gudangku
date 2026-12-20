<?php

namespace App\Models;

use CodeIgniter\Model;

class StockInItemModel extends Model
{
    protected $table            = 'stock_in_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['stock_in_id', 'product_id', 'quantity', 'purchase_price', 'created_at'];
    protected $useTimestamps    = false;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getByStockInId(int $stockInId): array
    {
        return $this->select('stock_in_items.*, products.code as product_code, products.name as product_name, units.code as unit_code, units.name as unit_name')
            ->join('products', 'products.id = stock_in_items.product_id', 'left')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->where('stock_in_items.stock_in_id', $stockInId)
            ->orderBy('stock_in_items.id', 'ASC')
            ->findAll();
    }
}

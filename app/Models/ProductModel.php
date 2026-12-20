<?php

namespace App\Models;

use App\Libraries\InventoryConstants;
use CodeIgniter\Model;

class ProductModel extends Model
{
    public const STATUS_NORMAL = InventoryConstants::STOCK_NORMAL;
    public const STATUS_LOW    = InventoryConstants::STOCK_LOW;
    public const STATUS_OUT    = InventoryConstants::STOCK_OUT;

    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['code', 'name', 'category_id', 'unit_id', 'purchase_price', 'stock', 'stock_minimum', 'description', 'photo', 'is_active'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    public static function determineStockStatus(int $stock, int $minimum): string
    {
        if ($stock <= 0) {
            return self::STATUS_OUT;
        }
        if ($stock <= $minimum) {
            return self::STATUS_LOW;
        }

        return self::STATUS_NORMAL;
    }

    /**
     * Ambil produk terpaginasi beserta relasi kategori dan satuan.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getProductsWithRelations(?string $keyword = null, $category_id = null, ?string $stock_status = null, int $perPage = 10): array
    {
        $productsTable = $this->db->prefixTable('products');
        $builder = $this->select('products.*, categories.name as category_name, units.name as unit_name, units.code as unit_code')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('units', 'units.id = products.unit_id', 'left');

        if ($keyword !== null && trim($keyword) !== '') {
            $term = trim($keyword);
            $builder->groupStart()
                ->like('products.name', $term)
                ->orLike('products.code', $term)
                ->groupEnd();
        }

        if ($category_id) {
            $builder->where('products.category_id', (int) $category_id);
        }

        if ($stock_status === self::STATUS_NORMAL) {
            $builder->where("{$productsTable}.stock > {$productsTable}.stock_minimum", null, false);
        } elseif ($stock_status === self::STATUS_LOW) {
            $builder->where('products.stock >', 0)
                ->where("{$productsTable}.stock <= {$productsTable}.stock_minimum", null, false);
        } elseif ($stock_status === self::STATUS_OUT) {
            $builder->where('products.stock <=', 0);
        }

        return $builder->orderBy('products.id', 'DESC')->paginate($perPage, 'default');
    }

    public function findWithRelations(int $id): ?array
    {
        $row = $this->select('products.*, categories.name as category_name, units.name as unit_name, units.code as unit_code')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->where('products.id', $id)
            ->first();

        return is_array($row) ? $row : null;
    }

    public function hasTransactionHistory(int $productId): bool
    {
        $tables = ['stock_in_items', 'stock_out_items', 'stock_movements', 'stock_adjustments'];
        foreach ($tables as $tbl) {
            if ($this->db->tableExists($tbl)) {
                $count = (int) $this->db->table($tbl)->where('product_id', $productId)->countAllResults();
                if ($count > 0) {
                    return true;
                }
            }
        }

        return false;
    }
}

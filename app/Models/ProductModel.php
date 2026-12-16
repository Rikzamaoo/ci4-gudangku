<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductModel extends Model
{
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

    // Fungsi bantuan untuk mengambil produk beserta nama kategori dan satuannya
    public function getProductsWithRelations($keyword = null, $category_id = null, $stock_status = null)
    {
        $builder = $this->select('products.*, categories.name as category_name, units.name as unit_name')
                        ->join('categories', 'categories.id = products.category_id', 'left')
                        ->join('units', 'units.id = products.unit_id', 'left');

        if ($keyword) {
            $builder->groupStart()
                    ->like('products.name', $keyword)
                    ->orLike('products.code', $keyword)
                    ->groupEnd();
        }

        if ($category_id) {
            $builder->where('products.category_id', $category_id);
        }

        if ($stock_status === 'low') {
            $builder->where('products.stock >', 0)
                    ->where('products.stock <= products.stock_minimum', null, false);
        } elseif ($stock_status === 'out') {
            $builder->where('products.stock <=', 0);
        } elseif ($stock_status === 'normal') {
            $builder->where('products.stock > products.stock_minimum', null, false);
        }

        // Urutkan berdasarkan yang terbaru
        return $builder->orderBy('products.id', 'DESC')->paginate(10, 'default');
    }
}
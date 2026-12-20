<?php
namespace App\Controllers;
use App\Libraries\InventoryConstants;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\StockMovementModel;
use App\Models\UnitModel;

class Products extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $unitModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->unitModel = new UnitModel();
    }

    public function index()
    {
        $keyword      = $this->request->getGet('search');
        $category_id  = $this->request->getGet('category');
        $stock_status = $this->request->getGet('stock_status');

        $data = [
            'title'               => 'Data Produk',
            'subtitle'            => 'Kelola daftar barang, kode SKU, kategori, harga beli, dan batas stok minimum',
            'breadcrumbs'         => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Produk'],
            ],
            'products'            => $this->productModel->getProductsWithRelations($keyword, $category_id, $stock_status),
            'pager'               => $this->productModel->pager,
            'categories'          => $this->categoryModel->where('is_active', 1)->findAll(),
            'search'              => $keyword,
            'category_filter'     => $category_id,
            'stock_status_filter' => $stock_status,
        ];
        return view('products/index', $data);
    }

    public function new()
    {
        return view('products/form', [
            'title'       => 'Tambah Produk',
            'subtitle'    => 'Daftarkan barang baru beserta kategori, satuan, dan batas stok minimum',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Produk', 'url' => site_url('/products')],
                ['label' => 'Tambah Produk'],
            ],
            'product'     => null,
            'categories'  => $this->categoryModel->where('is_active', 1)->findAll(),
            'units'       => $this->unitModel->where('is_active', 1)->findAll(),
        ]);
    }

    public function create()
    {
        $rules = [
            'code'           => 'required|is_unique[products.code]',
            'name'           => 'required',
            'category_id'    => 'required|numeric',
            'unit_id'        => 'required|numeric',
            'purchase_price' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'stock_minimum'  => 'permit_empty|integer|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->productModel->save([
            'code'           => $this->request->getPost('code'),
            'name'           => $this->request->getPost('name'),
            'category_id'    => $this->request->getPost('category_id'),
            'unit_id'        => $this->request->getPost('unit_id'),
            'purchase_price' => $this->request->getPost('purchase_price') ?: 0,
            'stock_minimum'  => $this->request->getPost('stock_minimum') ?: 0,
            'description'    => $this->request->getPost('description'),
            'stock'          => 0, // Stok awal 0, akan bertambah lewat transaksi
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Data produk tidak ditemukan.');
        }

        $data = [
            'title'       => 'Edit Produk',
            'subtitle'    => 'Perbarui informasi barang, harga beli, atau batas stok minimum',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Produk', 'url' => site_url('/products')],
                ['label' => 'Edit Produk'],
            ],
            'product'     => $product,
            'categories'  => $this->categoryModel->where('is_active', 1)->findAll(),
            'units'       => $this->unitModel->where('is_active', 1)->findAll(),
        ];

        return view('products/form', $data);
    }

    public function update($id)
    {
        $rules = [
            'code'           => "required|is_unique[products.code,id,{$id}]",
            'name'           => 'required',
            'category_id'    => 'required|numeric',
            'unit_id'        => 'required|numeric',
            'purchase_price' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'stock_minimum'  => 'permit_empty|integer|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Jangan update stok dari sini (stok hanya berubah via transaksi)
        $this->productModel->update($id, [
            'code'           => $this->request->getPost('code'),
            'name'           => $this->request->getPost('name'),
            'category_id'    => $this->request->getPost('category_id'),
            'unit_id'        => $this->request->getPost('unit_id'),
            'purchase_price' => $this->request->getPost('purchase_price') ?: 0,
            'stock_minimum'  => $this->request->getPost('stock_minimum') ?: 0,
            'description'    => $this->request->getPost('description'),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function show(int $id)
    {
        $product = $this->productModel->findWithRelations($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Data produk tidak ditemukan.');
        }

        $movementModel = new StockMovementModel();

        return view('products/show', [
            'title'           => 'Detail Produk',
            'subtitle'        => 'Informasi lengkap stok, harga, dan histori pergerakan barang',
            'breadcrumbs'     => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Produk', 'url' => site_url('/products')],
                ['label' => $product['name']],
            ],
            'product'         => $product,
            'movements'       => $movementModel->getRecentByProduct($id, 10),
            'movement_labels' => InventoryConstants::movementLabels(),
        ]);
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Data produk tidak ditemukan.');
        }

        if ($this->productModel->hasTransactionHistory((int) $id)) {
            $this->productModel->update($id, ['is_active' => InventoryConstants::STATUS_INACTIVE]);

            return redirect()->to('/products')->with(
                'warning',
                "Produk \"{$product['name']}\" memiliki riwayat transaksi sehingga tidak dihapus permanen, melainkan dinonaktifkan (BR-08)."
            );
        }

        $this->productModel->delete($id);
        return redirect()->to('/products')->with('success', 'Produk berhasil dihapus.');
    }
}
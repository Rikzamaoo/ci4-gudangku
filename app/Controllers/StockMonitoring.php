<?php

namespace App\Controllers;

use App\Libraries\InventoryConstants;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\StockAdjustmentModel;
use App\Models\StockMovementModel;
use App\Services\StockService;

class StockMonitoring extends BaseController
{
    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;
    protected StockMovementModel $movementModel;
    protected StockAdjustmentModel $adjustmentModel;
    protected StockService $stockService;

    public function __construct()
    {
        $this->productModel    = new ProductModel();
        $this->categoryModel   = new CategoryModel();
        $this->movementModel   = new StockMovementModel();
        $this->adjustmentModel = new StockAdjustmentModel();
        $this->stockService    = new StockService();
    }

    public function index()
    {
        $search      = $this->request->getGet('search');
        $categoryId  = $this->request->getGet('category');
        $stockStatus = $this->request->getGet('stock_status');

        $products = $this->productModel->getProductsWithRelations(
            $search !== null ? (string) $search : null,
            $categoryId,
            $stockStatus !== null ? (string) $stockStatus : null,
            10
        );

        $db           = \Config\Database::connect();
        $productsTbl  = $db->prefixTable('products');
        $totalSku     = (int) $db->table('products')->where('deleted_at', null)->countAllResults();
        $countNormal  = (int) $db->table('products')->where('deleted_at', null)->where("{$productsTbl}.stock > {$productsTbl}.stock_minimum", null, false)->countAllResults();
        $countLow     = (int) $db->table('products')->where('deleted_at', null)->where('stock >', 0)->where("{$productsTbl}.stock <= {$productsTbl}.stock_minimum", null, false)->countAllResults();
        $countOut     = (int) $db->table('products')->where('deleted_at', null)->where('stock <=', 0)->countAllResults();

        return view('stock/monitoring', [
            'title'               => 'Monitoring Stok',
            'subtitle'            => 'Pantau ketersediaan stok aktual terhadap batas minimum barang',
            'breadcrumbs'         => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Monitoring Stok'],
            ],
            'products'            => $products,
            'pager'               => $this->productModel->pager,
            'categories'          => $this->categoryModel->where('is_active', InventoryConstants::STATUS_ACTIVE)->orderBy('name', 'ASC')->findAll(),
            'search'              => $search,
            'category_filter'     => $categoryId,
            'stock_status_filter' => $stockStatus,
            'summary'             => [
                'total'  => $totalSku,
                'normal' => $countNormal,
                'low'    => $countLow,
                'out'    => $countOut,
            ],
        ]);
    }

    public function history()
    {
        $productId    = $this->request->getGet('product_id');
        $movementType = $this->request->getGet('movement_type');
        $dateFrom     = $this->request->getGet('date_from');
        $dateTo       = $this->request->getGet('date_to');
        $search       = $this->request->getGet('search');

        $movements = $this->movementModel->getFilteredHistory(
            $productId ? (int) $productId : null,
            $movementType !== null ? (string) $movementType : null,
            $dateFrom !== null ? (string) $dateFrom : null,
            $dateTo !== null ? (string) $dateTo : null,
            $search !== null ? (string) $search : null,
            15
        );

        return view('stock/history', [
            'title'           => 'Riwayat Pergerakan Stok',
            'subtitle'        => 'Log audit lengkap setiap perubahan stok dari transaksi masuk, keluar, adjustment, dan reversal',
            'breadcrumbs'     => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Monitoring Stok', 'url' => site_url('/stock')],
                ['label' => 'Riwayat Stok'],
            ],
            'movements'       => $movements,
            'pager'           => $this->movementModel->pager,
            'products'        => $this->productModel->orderBy('name', 'ASC')->findAll(),
            'movement_labels' => InventoryConstants::movementLabels(),
            'product_filter'  => $productId,
            'type_filter'     => $movementType,
            'date_from'       => $dateFrom,
            'date_to'         => $dateTo,
            'search'          => $search,
        ]);
    }

    public function exportHistoryCsv()
    {
        $productId    = $this->request->getGet('product_id');
        $movementType = $this->request->getGet('movement_type');
        $dateFrom     = $this->request->getGet('date_from');
        $dateTo       = $this->request->getGet('date_to');
        $search       = $this->request->getGet('search');

        $rows = $this->movementModel->getAllFilteredHistory(
            $productId ? (int) $productId : null,
            $movementType !== null ? (string) $movementType : null,
            $dateFrom !== null ? (string) $dateFrom : null,
            $dateTo !== null ? (string) $dateTo : null,
            $search !== null ? (string) $search : null
        );

        $labels = InventoryConstants::movementLabels();
        $safeCell = static function ($value): string {
            $str = (string) $value;
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'" . $str;
            }

            return $str;
        };

        $fp = fopen('php://temp', 'w+');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, ['Waktu', 'SKU', 'Nama Barang', 'Jenis Pergerakan', 'Qty', 'Stok Akhir', 'Satuan', 'Ref', 'Petugas', 'Catatan']);

        foreach ($rows as $row) {
            $type = (string) ($row['movement_type'] ?? '');
            fputcsv($fp, [
                $safeCell($row['created_at'] ?? ''),
                $safeCell($row['product_code'] ?? ''),
                $safeCell($row['product_name'] ?? ''),
                $safeCell($labels[$type] ?? $type),
                (int) ($row['quantity'] ?? 0),
                (int) ($row['balance_after'] ?? 0),
                $safeCell($row['unit_code'] ?? ''),
                $safeCell(($row['reference_type'] ?? '') . '#' . ($row['reference_id'] ?? '')),
                $safeCell($row['user_name'] ?? ''),
                $safeCell($row['notes'] ?? ''),
            ]);
        }

        rewind($fp);
        $csv = (string) stream_get_contents($fp);
        fclose($fp);

        $filename = 'riwayat-stok-' . date('Ymd-His') . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    public function adjustments()
    {
        $search   = $this->request->getGet('search');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');

        $adjustments = $this->adjustmentModel->getFilteredList(
            $search !== null ? (string) $search : null,
            $dateFrom !== null ? (string) $dateFrom : null,
            $dateTo !== null ? (string) $dateTo : null,
            10
        );

        $products = $this->productModel
            ->select('products.id, products.code, products.name, products.stock, units.code as unit_code')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->where('products.is_active', InventoryConstants::STATUS_ACTIVE)
            ->orderBy('products.name', 'ASC')
            ->findAll();

        return view('stock/adjustments', [
            'title'       => 'Penyesuaian Stok (Adjustment)',
            'subtitle'    => 'Prosedur khusus Admin untuk menyelaraskan stok sistem dengan hasil stok opname fisik',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Monitoring Stok', 'url' => site_url('/stock')],
                ['label' => 'Penyesuaian Stok'],
            ],
            'adjustments' => $adjustments,
            'pager'       => $this->adjustmentModel->pager,
            'products'    => $products,
            'search'      => $search,
            'date_from'   => $dateFrom,
            'date_to'     => $dateTo,
        ]);
    }

    public function createAdjustment()
    {
        $rules = [
            'product_id'      => 'required|is_natural_no_zero',
            'actual_stock'    => 'required|integer|greater_than_equal_to[0]',
            'adjustment_date' => 'required|valid_date[Y-m-d]',
            'reason'          => 'required|min_length[3]|max_length[500]',
        ];

        $messages = [
            'product_id' => [
                'required'           => 'Barang wajib dipilih.',
                'is_natural_no_zero' => 'Barang wajib dipilih.',
            ],
            'actual_stock' => [
                'required'              => 'Stok fisik aktual wajib diisi.',
                'integer'               => 'Stok fisik aktual harus berupa bilangan bulat.',
                'greater_than_equal_to' => 'Stok fisik tidak boleh bernilai negatif.',
            ],
            'adjustment_date' => [
                'required'   => 'Tanggal penyesuaian wajib diisi.',
                'valid_date' => 'Format tanggal tidak valid.',
            ],
            'reason' => [
                'required'   => 'Alasan / catatan opname wajib diisi.',
                'min_length' => 'Alasan penyesuaian minimal 3 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $res = $this->stockService->createAdjustment(
                (int) $this->request->getPost('product_id'),
                (int) $this->request->getPost('actual_stock'),
                (string) $this->request->getPost('adjustment_date'),
                (string) $this->request->getPost('reason'),
                (int) session()->get('user_id')
            );

            return redirect()->to('/stock/adjustments')
                ->with('success', "Penyesuaian stok {$res['adjustment_number']} berhasil disimpan dan tercatat di riwayat pergerakan stok.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}

<?php

namespace App\Controllers;

use App\Libraries\InventoryConstants;
use App\Models\ProductModel;
use App\Models\ReversalModel;
use App\Models\StockInItemModel;
use App\Models\StockInModel;
use App\Models\SupplierModel;
use App\Services\StockService;

class StockIn extends BaseController
{
    protected StockInModel $stockInModel;
    protected StockInItemModel $itemModel;
    protected SupplierModel $supplierModel;
    protected ProductModel $productModel;
    protected ReversalModel $reversalModel;
    protected StockService $stockService;

    public function __construct()
    {
        $this->stockInModel  = new StockInModel();
        $this->itemModel     = new StockInItemModel();
        $this->supplierModel = new SupplierModel();
        $this->productModel  = new ProductModel();
        $this->reversalModel = new ReversalModel();
        $this->stockService  = new StockService();
    }

    public function index()
    {
        $search     = $this->request->getGet('search');
        $dateFrom   = $this->request->getGet('date_from');
        $dateTo     = $this->request->getGet('date_to');
        $supplierId = $this->request->getGet('supplier_id');
        $status     = $this->request->getGet('status');

        $transactions = $this->stockInModel->getFilteredList(
            $search !== null ? (string) $search : null,
            $dateFrom !== null ? (string) $dateFrom : null,
            $dateTo !== null ? (string) $dateTo : null,
            $supplierId ? (int) $supplierId : null,
            $status !== null ? (string) $status : null
        );

        return view('stock_in/index', [
            'title'           => 'Barang Masuk',
            'subtitle'        => 'Catat penerimaan barang dari supplier dan pantau histori transaksi masuk',
            'breadcrumbs'     => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Barang Masuk'],
            ],
            'transactions'    => $transactions,
            'pager'           => $this->stockInModel->pager,
            'suppliers'       => $this->supplierModel->orderBy('name', 'ASC')->findAll(),
            'search'          => $search,
            'date_from'       => $dateFrom,
            'date_to'         => $dateTo,
            'supplier_filter' => $supplierId,
            'status_filter'   => $status,
        ]);
    }

    public function new()
    {
        $token = bin2hex(random_bytes(16));
        session()->set('stock_in_token', $token);

        $products = $this->productModel
            ->select('products.id, products.code, products.name, products.purchase_price, products.stock, units.code as unit_code, units.name as unit_name')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->where('products.is_active', InventoryConstants::STATUS_ACTIVE)
            ->orderBy('products.name', 'ASC')
            ->findAll();

        return view('stock_in/create', [
            'title'             => 'Catat Barang Masuk',
            'subtitle'          => 'Input transaksi penerimaan multi-item barang dari supplier',
            'breadcrumbs'       => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Barang Masuk', 'url' => site_url('/stock-in')],
                ['label' => 'Catat Barang Masuk'],
            ],
            'suggested_number'  => $this->stockInModel->generateTransactionNumber(date('Y-m-d')),
            'suppliers'         => $this->supplierModel->where('is_active', InventoryConstants::STATUS_ACTIVE)->orderBy('name', 'ASC')->findAll(),
            'products'          => $products,
            'submission_token'  => $token,
        ]);
    }

    public function create()
    {
        $sessionToken = (string) session()->get('stock_in_token');
        $formToken    = (string) $this->request->getPost('submission_token');
        if (($sessionToken !== '' || $formToken !== '') && ($sessionToken === '' || $formToken === '' || ! hash_equals($sessionToken, $formToken))) {
            return redirect()->to('/stock-in')->with('error', 'Transaksi ini sudah pernah diproses atau sesi formulir kedaluwarsa.');
        }

        $rules = [
            'supplier_id'      => 'required|is_natural_no_zero',
            'transaction_date' => 'required|valid_date[Y-m-d]',
        ];
        $messages = [
            'supplier_id' => [
                'required'            => 'Supplier wajib dipilih.',
                'is_natural_no_zero'  => 'Supplier wajib dipilih.',
            ],
            'transaction_date' => [
                'required'   => 'Tanggal transaksi wajib diisi.',
                'valid_date' => 'Format tanggal transaksi tidak valid.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productIds = (array) $this->request->getPost('product_id');
        $quantities = (array) $this->request->getPost('quantity');
        $prices     = (array) $this->request->getPost('purchase_price');

        $items = [];
        $count = max(count($productIds), count($quantities));
        for ($i = 0; $i < $count; $i++) {
            $pid = (int) ($productIds[$i] ?? 0);
            $qty = $quantities[$i] ?? '';
            $prc = $prices[$i] ?? 0;
            if ($pid === 0 && ($qty === '' || $qty === null)) {
                continue;
            }
            $items[] = [
                'product_id'     => $pid,
                'quantity'       => $qty,
                'purchase_price' => $prc !== '' ? $prc : 0,
            ];
        }

        try {
            $result = $this->stockService->createStockIn(
                [
                    'supplier_id'      => (int) $this->request->getPost('supplier_id'),
                    'transaction_date' => (string) $this->request->getPost('transaction_date'),
                    'notes'            => (string) $this->request->getPost('notes'),
                ],
                $items,
                (int) session()->get('user_id')
            );

            session()->remove('stock_in_token');

            return redirect()->to('/stock-in/show/' . $result['id'])
                ->with('success', "Transaksi barang masuk {$result['transaction_number']} berhasil diposting dan stok telah diperbarui.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $tx = $this->stockInModel->findDetail($id);
        if (! $tx) {
            return redirect()->to('/stock-in')->with('error', 'Transaksi barang masuk tidak ditemukan.');
        }

        $items    = $this->itemModel->getByStockInId($id);
        $reversal = $this->reversalModel->findByOriginal(ReversalModel::ORIGINAL_STOCK_IN, $id);

        return view('stock_in/show', [
            'title'       => 'Detail Barang Masuk',
            'subtitle'    => 'Rincian penerimaan barang dan jejak audit transaksi',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Barang Masuk', 'url' => site_url('/stock-in')],
                ['label' => $tx['transaction_number']],
            ],
            'tx'          => $tx,
            'items'       => $items,
            'reversal'    => $reversal,
        ]);
    }

    public function reverse(int $id)
    {
        if (! $this->validate(['reason' => 'required|min_length[3]'], [
            'reason' => [
                'required'   => 'Alasan pembatalan (reversal) wajib diisi.',
                'min_length' => 'Alasan pembatalan minimal 3 karakter.',
            ],
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $res = $this->stockService->reverseStockIn(
                $id,
                (string) $this->request->getPost('reason'),
                (int) session()->get('user_id')
            );

            return redirect()->to('/stock-in/show/' . $id)
                ->with('success', "Transaksi {$res['transaction_number']} berhasil dibatalkan (reversed) dan stok telah dikoreksi.");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

<?php

namespace App\Controllers;

use App\Libraries\InventoryConstants;
use App\Models\ProductModel;
use App\Models\ReversalModel;
use App\Models\StockOutItemModel;
use App\Models\StockOutModel;
use App\Services\StockService;

class StockOut extends BaseController
{
    protected StockOutModel $stockOutModel;
    protected StockOutItemModel $itemModel;
    protected ProductModel $productModel;
    protected ReversalModel $reversalModel;
    protected StockService $stockService;

    public function __construct()
    {
        $this->stockOutModel = new StockOutModel();
        $this->itemModel     = new StockOutItemModel();
        $this->productModel  = new ProductModel();
        $this->reversalModel = new ReversalModel();
        $this->stockService  = new StockService();
    }

    public function index()
    {
        $search      = $this->request->getGet('search');
        $dateFrom    = $this->request->getGet('date_from');
        $dateTo      = $this->request->getGet('date_to');
        $destination = $this->request->getGet('destination');
        $status      = $this->request->getGet('status');

        $transactions = $this->stockOutModel->getFilteredList(
            $search !== null ? (string) $search : null,
            $dateFrom !== null ? (string) $dateFrom : null,
            $dateTo !== null ? (string) $dateTo : null,
            $destination !== null ? (string) $destination : null,
            $status !== null ? (string) $status : null
        );

        return view('stock_out/index', [
            'title'              => 'Barang Keluar',
            'subtitle'           => 'Catat pengeluaran barang ke penerima/departemen dengan validasi anti-stok-negatif',
            'breadcrumbs'        => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Barang Keluar'],
            ],
            'transactions'       => $transactions,
            'pager'              => $this->stockOutModel->pager,
            'search'             => $search,
            'date_from'          => $dateFrom,
            'date_to'            => $dateTo,
            'destination_filter' => $destination,
            'status_filter'      => $status,
        ]);
    }

    public function new()
    {
        $token = bin2hex(random_bytes(16));
        session()->set('stock_out_token', $token);

        $products = $this->productModel
            ->select('products.id, products.code, products.name, products.stock, units.code as unit_code, units.name as unit_name')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->where('products.is_active', InventoryConstants::STATUS_ACTIVE)
            ->orderBy('products.name', 'ASC')
            ->findAll();

        return view('stock_out/create', [
            'title'            => 'Catat Barang Keluar',
            'subtitle'         => 'Input transaksi pengeluaran multi-item dengan pemeriksaan stok aktual',
            'breadcrumbs'      => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Barang Keluar', 'url' => site_url('/stock-out')],
                ['label' => 'Catat Barang Keluar'],
            ],
            'suggested_number' => $this->stockOutModel->generateTransactionNumber(date('Y-m-d')),
            'products'         => $products,
            'submission_token' => $token,
        ]);
    }

    public function create()
    {
        $sessionToken = (string) session()->get('stock_out_token');
        $formToken    = (string) $this->request->getPost('submission_token');
        if (($sessionToken !== '' || $formToken !== '') && ($sessionToken === '' || $formToken === '' || ! hash_equals($sessionToken, $formToken))) {
            return redirect()->to('/stock-out')->with('error', 'Transaksi ini sudah pernah diproses atau sesi formulir kedaluwarsa.');
        }

        $rules = [
            'destination'      => 'required|min_length[2]|max_length[150]',
            'transaction_date' => 'required|valid_date[Y-m-d]',
        ];
        $messages = [
            'destination' => [
                'required'   => 'Penerima atau departemen/tujuan pengeluaran wajib diisi.',
                'min_length' => 'Tujuan pengeluaran minimal 2 karakter.',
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

        $items = [];
        $count = max(count($productIds), count($quantities));
        for ($i = 0; $i < $count; $i++) {
            $pid = (int) ($productIds[$i] ?? 0);
            $qty = $quantities[$i] ?? '';
            if ($pid === 0 && ($qty === '' || $qty === null)) {
                continue;
            }
            $items[] = [
                'product_id' => $pid,
                'quantity'   => $qty,
            ];
        }

        try {
            $result = $this->stockService->createStockOut(
                [
                    'destination'      => (string) $this->request->getPost('destination'),
                    'transaction_date' => (string) $this->request->getPost('transaction_date'),
                    'notes'            => (string) $this->request->getPost('notes'),
                ],
                $items,
                (int) session()->get('user_id')
            );

            session()->remove('stock_out_token');

            return redirect()->to('/stock-out/show/' . $result['id'])
                ->with('success', "Transaksi barang keluar {$result['transaction_number']} berhasil diposting dan stok telah dikurangi.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $tx = $this->stockOutModel->findDetail($id);
        if (! $tx) {
            return redirect()->to('/stock-out')->with('error', 'Transaksi barang keluar tidak ditemukan.');
        }

        $items    = $this->itemModel->getByStockOutId($id);
        $reversal = $this->reversalModel->findByOriginal(ReversalModel::ORIGINAL_STOCK_OUT, $id);

        return view('stock_out/show', [
            'title'       => 'Detail Barang Keluar',
            'subtitle'    => 'Rincian pengeluaran barang dan jejak audit transaksi',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Barang Keluar', 'url' => site_url('/stock-out')],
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
            $res = $this->stockService->reverseStockOut(
                $id,
                (string) $this->request->getPost('reason'),
                (int) session()->get('user_id')
            );

            return redirect()->to('/stock-out/show/' . $id)
                ->with('success', "Transaksi {$res['transaction_number']} berhasil dibatalkan (reversed) dan stok telah dikembalikan.");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

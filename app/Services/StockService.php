<?php

namespace App\Services;

use App\Libraries\InventoryConstants;
use App\Models\ProductModel;
use App\Models\ReversalModel;
use App\Models\StockAdjustmentModel;
use App\Models\StockInItemModel;
use App\Models\StockInModel;
use App\Models\StockMovementModel;
use App\Models\StockOutItemModel;
use App\Models\StockOutModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use RuntimeException;

class StockService
{
    protected BaseConnection $db;
    protected ProductModel $productModel;
    protected StockInModel $stockInModel;
    protected StockInItemModel $stockInItemModel;
    protected StockOutModel $stockOutModel;
    protected StockOutItemModel $stockOutItemModel;
    protected StockMovementModel $movementModel;
    protected ReversalModel $reversalModel;
    protected StockAdjustmentModel $adjustmentModel;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db               = $db ?? Database::connect();
        $this->productModel     = new ProductModel();
        $this->stockInModel     = new StockInModel();
        $this->stockInItemModel = new StockInItemModel();
        $this->stockOutModel    = new StockOutModel();
        $this->stockOutItemModel = new StockOutItemModel();
        $this->movementModel    = new StockMovementModel();
        $this->reversalModel    = new ReversalModel();
        $this->adjustmentModel  = new StockAdjustmentModel();
    }

    /**
     * Kunci baris produk di dalam database transaction untuk mencegah race condition.
     */
    protected function lockProductRow(int $productId): ?array
    {
        $table  = $this->db->prefixTable('products');
        $sql    = "SELECT id, code, name, stock, stock_minimum, purchase_price, is_active FROM {$table} WHERE id = ? AND deleted_at IS NULL";
        if ($this->db->DBDriver === 'MySQLi') {
            $sql .= ' FOR UPDATE';
        }

        $row = $this->db->query($sql, [$productId])->getRowArray();

        return is_array($row) ? $row : null;
    }

    protected function isDuplicateKeyError(\Throwable $e): bool
    {
        return (int) $e->getCode() === 1062 || str_contains($e->getMessage(), 'Duplicate entry');
    }

    /**
     * @return list<int>
     */
    protected function extractSortedProductIds(array $items): array
    {
        $ids = [];
        foreach ($items as $item) {
            $pid = (int) ($item['product_id'] ?? 0);
            if ($pid > 0) {
                $ids[$pid] = $pid;
            }
        }
        $list = array_values($ids);
        sort($list);

        return $list;
    }

    /**
     * Simpan transaksi barang masuk multi-item secara atomik.
     *
     * @param array<string, mixed>              $header
     * @param array<int, array<string, mixed>>  $items
     * @return array<string, mixed>
     */
    public function createStockIn(array $header, array $items, int $userId): array
    {
        if (empty($items)) {
            throw new RuntimeException('Minimal harus ada satu barang dalam transaksi masuk.');
        }

        $supplierId      = (int) ($header['supplier_id'] ?? 0);
        $transactionDate = trim((string) ($header['transaction_date'] ?? ''));
        $notes           = trim((string) ($header['notes'] ?? ''));
        $txNumber        = trim((string) ($header['transaction_number'] ?? ''));

        if ($supplierId <= 0) {
            throw new RuntimeException('Supplier wajib dipilih.');
        }
        if ($transactionDate === '') {
            throw new RuntimeException('Tanggal transaksi wajib diisi.');
        }

        // Validasi daftar item sebelum transaksi database
        $normalizedItems = [];
        foreach ($items as $idx => $item) {
            $pid      = (int) ($item['product_id'] ?? 0);
            $qtyRaw   = $item['quantity'] ?? 0;
            $priceRaw = $item['purchase_price'] ?? 0;

            if ($pid <= 0) {
                throw new RuntimeException('Baris ke-' . ($idx + 1) . ': barang wajib dipilih.');
            }
            if (! is_numeric($qtyRaw) || (int) $qtyRaw <= 0 || (string) (int) $qtyRaw !== (string) $qtyRaw) {
                throw new RuntimeException('Baris ke-' . ($idx + 1) . ': kuantitas harus berupa bilangan bulat lebih dari 0.');
            }
            if (! is_numeric($priceRaw) || (float) $priceRaw < 0) {
                throw new RuntimeException('Baris ke-' . ($idx + 1) . ': harga beli tidak boleh bernilai negatif.');
            }

            $normalizedItems[] = [
                'product_id'     => $pid,
                'quantity'       => (int) $qtyRaw,
                'purchase_price' => round((float) $priceRaw, 2),
            ];
        }

        $this->db->transBegin();

        try {
            $supplier = $this->db->table('suppliers')
                ->where('id', $supplierId)
                ->where('deleted_at', null)
                ->get()
                ->getRowArray();

            if (! $supplier) {
                throw new RuntimeException('Supplier yang dipilih tidak valid atau sudah dihapus.');
            }

            if ($txNumber === '') {
                $txNumber = $this->stockInModel->generateTransactionNumber($transactionDate);
            }

            $exists = $this->db->table('stock_ins')
                ->where('transaction_number', $txNumber)
                ->countAllResults();
            if ($exists > 0) {
                throw new RuntimeException("Nomor transaksi \"{$txNumber}\" sudah pernah diposting.");
            }

            $now       = date('Y-m-d H:i:s');
            $stockInId = $this->stockInModel->insert([
                'transaction_number' => $txNumber,
                'type'               => InventoryConstants::STOCK_IN_TYPE_RECEIPT,
                'supplier_id'        => $supplierId,
                'transaction_date'   => $transactionDate,
                'notes'              => $notes !== '' ? $notes : null,
                'user_id'            => $userId,
                'status'             => InventoryConstants::TX_STATUS_POSTED,
            ], true);

            if (! $stockInId) {
                throw new RuntimeException('Gagal menyimpan header transaksi barang masuk.');
            }

            // Kunci semua baris produk yang terlibat secara terurut
            $lockedProducts = [];
            foreach ($this->extractSortedProductIds($normalizedItems) as $pid) {
                $row = $this->lockProductRow($pid);
                if (! $row || (int) $row['is_active'] !== InventoryConstants::STATUS_ACTIVE) {
                    throw new RuntimeException('Barang tidak ditemukan atau berstatus nonaktif.');
                }
                $lockedProducts[$pid] = $row;
            }

            foreach ($normalizedItems as $item) {
                $pid = (int) $item['product_id'];
                $qty = (int) $item['quantity'];

                $this->stockInItemModel->insert([
                    'stock_in_id'    => (int) $stockInId,
                    'product_id'     => $pid,
                    'quantity'       => $qty,
                    'purchase_price' => $item['purchase_price'],
                    'created_at'     => $now,
                ]);

                $currentStock = (int) $lockedProducts[$pid]['stock'];
                $newStock     = $currentStock + $qty;
                $lockedProducts[$pid]['stock'] = $newStock;

                $this->db->table('products')
                    ->where('id', $pid)
                    ->update([
                        'stock'      => $newStock,
                        'updated_at' => $now,
                    ]);

                $this->movementModel->insert([
                    'product_id'     => $pid,
                    'movement_type'  => InventoryConstants::MOVEMENT_IN,
                    'quantity'       => $qty,
                    'balance_after'  => $newStock,
                    'reference_type' => 'stock_in',
                    'reference_id'   => (int) $stockInId,
                    'user_id'        => $userId,
                    'notes'          => "Barang masuk {$txNumber}" . ($notes !== '' ? " — {$notes}" : ''),
                    'created_at'     => $now,
                ]);
            }

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaksi database barang masuk gagal diselesaikan.');
            }

            $this->db->transCommit();

            return [
                'id'                 => (int) $stockInId,
                'transaction_number' => $txNumber,
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($this->isDuplicateKeyError($e)) {
                throw new RuntimeException('Nomor transaksi baru saja dipakai pengguna lain. Silakan klik simpan kembali.', 0, $e);
            }
            throw $e;
        }
    }

    /**
     * Reversal (pembatalan resmi) transaksi barang masuk yang sudah diposting.
     *
     * @return array<string, mixed>
     */
    public function reverseStockIn(int $stockInId, string $reason, int $userId): array
    {
        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw new RuntimeException('Alasan pembatalan (reversal) wajib diisi.');
        }

        $this->db->transBegin();

        try {
            $table = $this->db->prefixTable('stock_ins');
            $sql   = "SELECT * FROM {$table} WHERE id = ?";
            if ($this->db->DBDriver === 'MySQLi') {
                $sql .= ' FOR UPDATE';
            }
            $tx = $this->db->query($sql, [$stockInId])->getRowArray();

            if (! $tx) {
                throw new RuntimeException('Transaksi barang masuk tidak ditemukan.');
            }
            if ($tx['status'] !== InventoryConstants::TX_STATUS_POSTED) {
                throw new RuntimeException('Transaksi ini sudah dibatalkan (reversed) sebelumnya.');
            }

            $items = $this->stockInItemModel->where('stock_in_id', $stockInId)->findAll();
            if (empty($items)) {
                throw new RuntimeException('Detail item transaksi barang masuk tidak ditemukan.');
            }

            $lockedProducts = [];
            foreach ($this->extractSortedProductIds($items) as $pid) {
                $row = $this->lockProductRow($pid);
                if (! $row) {
                    throw new RuntimeException('Produk terkait transaksi tidak ditemukan.');
                }
                $lockedProducts[$pid] = $row;
            }

            $now = date('Y-m-d H:i:s');

            foreach ($items as $item) {
                $pid          = (int) $item['product_id'];
                $qty          = (int) $item['quantity'];
                $currentStock = (int) $lockedProducts[$pid]['stock'];
                $newStock     = $currentStock - $qty;

                if ($newStock < 0) {
                    $name = (string) $lockedProducts[$pid]['name'];
                    $code = (string) $lockedProducts[$pid]['code'];
                    throw new RuntimeException(
                        "Reversal ditolak: stok produk \"{$name}\" ({$code}) saat ini ({$currentStock}) lebih kecil dari jumlah yang akan dibatalkan ({$qty}) karena sebagian stok sudah keluar."
                    );
                }

                $lockedProducts[$pid]['stock'] = $newStock;

                $this->db->table('products')
                    ->where('id', $pid)
                    ->update([
                        'stock'      => $newStock,
                        'updated_at' => $now,
                    ]);

                $this->movementModel->insert([
                    'product_id'     => $pid,
                    'movement_type'  => InventoryConstants::MOVEMENT_REVERSAL_IN,
                    'quantity'       => $qty,
                    'balance_after'  => $newStock,
                    'reference_type' => 'stock_in',
                    'reference_id'   => $stockInId,
                    'user_id'        => $userId,
                    'notes'          => "Reversal barang masuk {$tx['transaction_number']}: {$cleanReason}",
                    'created_at'     => $now,
                ]);
            }

            $this->db->table('stock_ins')
                ->where('id', $stockInId)
                ->update([
                    'status'     => InventoryConstants::TX_STATUS_REVERSED,
                    'updated_at' => $now,
                ]);

            $this->reversalModel->insert([
                'original_type' => ReversalModel::ORIGINAL_STOCK_IN,
                'original_id'   => $stockInId,
                'reason'        => $cleanReason,
                'user_id'       => $userId,
                'created_at'    => $now,
            ]);

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Proses reversal barang masuk gagal diselesaikan.');
            }

            $this->db->transCommit();

            return [
                'id'                 => $stockInId,
                'transaction_number' => $tx['transaction_number'],
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Simpan transaksi barang keluar multi-item secara atomik dengan row locking.
     *
     * @param array<string, mixed>              $header
     * @param array<int, array<string, mixed>>  $items
     * @return array<string, mixed>
     */
    public function createStockOut(array $header, array $items, int $userId): array
    {
        if (empty($items)) {
            throw new RuntimeException('Minimal harus ada satu barang dalam transaksi keluar.');
        }

        $destination     = trim((string) ($header['destination'] ?? ''));
        $transactionDate = trim((string) ($header['transaction_date'] ?? ''));
        $notes           = trim((string) ($header['notes'] ?? ''));
        $txNumber        = trim((string) ($header['transaction_number'] ?? ''));

        if ($destination === '') {
            throw new RuntimeException('Penerima atau departemen/tujuan pengeluaran wajib diisi.');
        }
        if ($transactionDate === '') {
            throw new RuntimeException('Tanggal transaksi wajib diisi.');
        }

        $normalizedItems  = [];
        $requestedTotals  = [];
        foreach ($items as $idx => $item) {
            $pid    = (int) ($item['product_id'] ?? 0);
            $qtyRaw = $item['quantity'] ?? 0;

            if ($pid <= 0) {
                throw new RuntimeException('Baris ke-' . ($idx + 1) . ': barang wajib dipilih.');
            }
            if (! is_numeric($qtyRaw) || (int) $qtyRaw <= 0 || (string) (int) $qtyRaw !== (string) $qtyRaw) {
                throw new RuntimeException('Baris ke-' . ($idx + 1) . ': kuantitas keluar harus berupa bilangan bulat lebih dari 0.');
            }

            $qty = (int) $qtyRaw;
            $normalizedItems[] = [
                'product_id' => $pid,
                'quantity'   => $qty,
            ];
            $requestedTotals[$pid] = ($requestedTotals[$pid] ?? 0) + $qty;
        }

        $this->db->transBegin();

        try {
            if ($txNumber === '') {
                $txNumber = $this->stockOutModel->generateTransactionNumber($transactionDate);
            }

            $exists = $this->db->table('stock_outs')
                ->where('transaction_number', $txNumber)
                ->countAllResults();
            if ($exists > 0) {
                throw new RuntimeException("Nomor transaksi \"{$txNumber}\" sudah pernah diposting.");
            }

            // Kunci semua produk yang terlibat secara terurut lalu validasi akumulasi stok (BR-04)
            $lockedProducts = [];
            foreach ($this->extractSortedProductIds($normalizedItems) as $pid) {
                $row = $this->lockProductRow($pid);
                if (! $row || (int) $row['is_active'] !== InventoryConstants::STATUS_ACTIVE) {
                    throw new RuntimeException('Barang tidak ditemukan atau berstatus nonaktif.');
                }

                $available = (int) $row['stock'];
                $needed    = (int) $requestedTotals[$pid];
                if ($available < $needed) {
                    throw new RuntimeException(
                        "Stok barang \"{$row['name']}\" ({$row['code']}) tidak mencukupi. Stok tersedia: {$available}, total diminta: {$needed}."
                    );
                }

                $lockedProducts[$pid] = $row;
            }

            $now        = date('Y-m-d H:i:s');
            $stockOutId = $this->stockOutModel->insert([
                'transaction_number' => $txNumber,
                'destination'        => $destination,
                'transaction_date'   => $transactionDate,
                'notes'              => $notes !== '' ? $notes : null,
                'user_id'            => $userId,
                'status'             => InventoryConstants::TX_STATUS_POSTED,
            ], true);

            if (! $stockOutId) {
                throw new RuntimeException('Gagal menyimpan header transaksi barang keluar.');
            }

            foreach ($normalizedItems as $item) {
                $pid = (int) $item['product_id'];
                $qty = (int) $item['quantity'];

                $this->stockOutItemModel->insert([
                    'stock_out_id' => (int) $stockOutId,
                    'product_id'   => $pid,
                    'quantity'     => $qty,
                    'created_at'   => $now,
                ]);

                $currentStock = (int) $lockedProducts[$pid]['stock'];
                $newStock     = $currentStock - $qty;
                if ($newStock < 0) {
                    throw new RuntimeException('Stok tidak diperbolehkan menjadi negatif.');
                }
                $lockedProducts[$pid]['stock'] = $newStock;

                $this->db->table('products')
                    ->where('id', $pid)
                    ->update([
                        'stock'      => $newStock,
                        'updated_at' => $now,
                    ]);

                $this->movementModel->insert([
                    'product_id'     => $pid,
                    'movement_type'  => InventoryConstants::MOVEMENT_OUT,
                    'quantity'       => $qty,
                    'balance_after'  => $newStock,
                    'reference_type' => 'stock_out',
                    'reference_id'   => (int) $stockOutId,
                    'user_id'        => $userId,
                    'notes'          => "Barang keluar {$txNumber} ({$destination})" . ($notes !== '' ? " — {$notes}" : ''),
                    'created_at'     => $now,
                ]);
            }

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaksi database barang keluar gagal diselesaikan.');
            }

            $this->db->transCommit();

            return [
                'id'                 => (int) $stockOutId,
                'transaction_number' => $txNumber,
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($this->isDuplicateKeyError($e)) {
                throw new RuntimeException('Nomor transaksi baru saja dipakai pengguna lain. Silakan klik simpan kembali.', 0, $e);
            }
            throw $e;
        }
    }

    /**
     * Reversal transaksi barang keluar yang sudah diposting.
     *
     * @return array<string, mixed>
     */
    public function reverseStockOut(int $stockOutId, string $reason, int $userId): array
    {
        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw new RuntimeException('Alasan pembatalan (reversal) wajib diisi.');
        }

        $this->db->transBegin();

        try {
            $table = $this->db->prefixTable('stock_outs');
            $sql   = "SELECT * FROM {$table} WHERE id = ?";
            if ($this->db->DBDriver === 'MySQLi') {
                $sql .= ' FOR UPDATE';
            }
            $tx = $this->db->query($sql, [$stockOutId])->getRowArray();

            if (! $tx) {
                throw new RuntimeException('Transaksi barang keluar tidak ditemukan.');
            }
            if ($tx['status'] !== InventoryConstants::TX_STATUS_POSTED) {
                throw new RuntimeException('Transaksi ini sudah dibatalkan (reversed) sebelumnya.');
            }

            $items = $this->stockOutItemModel->where('stock_out_id', $stockOutId)->findAll();
            if (empty($items)) {
                throw new RuntimeException('Detail item transaksi barang keluar tidak ditemukan.');
            }

            $lockedProducts = [];
            foreach ($this->extractSortedProductIds($items) as $pid) {
                $row = $this->lockProductRow($pid);
                if (! $row) {
                    throw new RuntimeException('Produk terkait transaksi tidak ditemukan.');
                }
                $lockedProducts[$pid] = $row;
            }

            $now = date('Y-m-d H:i:s');

            foreach ($items as $item) {
                $pid          = (int) $item['product_id'];
                $qty          = (int) $item['quantity'];
                $currentStock = (int) $lockedProducts[$pid]['stock'];
                $newStock     = $currentStock + $qty;
                $lockedProducts[$pid]['stock'] = $newStock;

                $this->db->table('products')
                    ->where('id', $pid)
                    ->update([
                        'stock'      => $newStock,
                        'updated_at' => $now,
                    ]);

                $this->movementModel->insert([
                    'product_id'     => $pid,
                    'movement_type'  => InventoryConstants::MOVEMENT_REVERSAL_OUT,
                    'quantity'       => $qty,
                    'balance_after'  => $newStock,
                    'reference_type' => 'stock_out',
                    'reference_id'   => $stockOutId,
                    'user_id'        => $userId,
                    'notes'          => "Reversal barang keluar {$tx['transaction_number']}: {$cleanReason}",
                    'created_at'     => $now,
                ]);
            }

            $this->db->table('stock_outs')
                ->where('id', $stockOutId)
                ->update([
                    'status'     => InventoryConstants::TX_STATUS_REVERSED,
                    'updated_at' => $now,
                ]);

            $this->reversalModel->insert([
                'original_type' => ReversalModel::ORIGINAL_STOCK_OUT,
                'original_id'   => $stockOutId,
                'reason'        => $cleanReason,
                'user_id'       => $userId,
                'created_at'    => $now,
            ]);

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Proses reversal barang keluar gagal diselesaikan.');
            }

            $this->db->transCommit();

            return [
                'id'                 => $stockOutId,
                'transaction_number' => $tx['transaction_number'],
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Prosedur Stock Adjustment (khusus Admin) untuk menyelaraskan stok sistem dengan hasil stok opname fisik.
     *
     * @return array<string, mixed>
     */
    public function createAdjustment(int $productId, int $actualStock, string $adjustmentDate, string $reason, int $userId): array
    {
        $cleanReason = trim($reason);
        if ($actualStock < 0) {
            throw new RuntimeException('Stok fisik aktual tidak boleh kurang dari 0.');
        }
        if ($adjustmentDate === '') {
            throw new RuntimeException('Tanggal penyesuaian wajib diisi.');
        }
        if ($cleanReason === '') {
            throw new RuntimeException('Alasan / berita acara penyesuaian stok wajib diisi.');
        }

        $this->db->transBegin();

        try {
            $product = $this->lockProductRow($productId);
            if (! $product) {
                throw new RuntimeException('Produk tidak ditemukan.');
            }

            $systemStock = (int) $product['stock'];
            $difference  = $actualStock - $systemStock;

            if ($difference === 0) {
                throw new RuntimeException('Stok fisik sama dengan stok sistem saat ini, tidak ada selisih yang perlu disesuaikan.');
            }

            $adjNumber = $this->adjustmentModel->generateAdjustmentNumber($adjustmentDate);
            $now       = date('Y-m-d H:i:s');

            $adjId = $this->adjustmentModel->insert([
                'adjustment_number' => $adjNumber,
                'product_id'        => $productId,
                'adjustment_date'   => $adjustmentDate,
                'system_stock'      => $systemStock,
                'actual_stock'      => $actualStock,
                'difference'        => $difference,
                'reason'            => $cleanReason,
                'user_id'           => $userId,
            ], true);

            if (! $adjId) {
                throw new RuntimeException('Gagal menyimpan catatan penyesuaian stok.');
            }

            $this->db->table('products')
                ->where('id', $productId)
                ->update([
                    'stock'      => $actualStock,
                    'updated_at' => $now,
                ]);

            $movementType = $difference > 0
                ? InventoryConstants::MOVEMENT_ADJUSTMENT_IN
                : InventoryConstants::MOVEMENT_ADJUSTMENT_OUT;

            $this->movementModel->insert([
                'product_id'     => $productId,
                'movement_type'  => $movementType,
                'quantity'       => abs($difference),
                'balance_after'  => $actualStock,
                'reference_type' => 'stock_adjustment',
                'reference_id'   => (int) $adjId,
                'user_id'        => $userId,
                'notes'          => "Adjustment {$adjNumber} ({$systemStock} -> {$actualStock}): {$cleanReason}",
                'created_at'     => $now,
            ]);

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Proses penyesuaian stok gagal diselesaikan.');
            }

            $this->db->transCommit();

            return [
                'id'                => (int) $adjId,
                'adjustment_number' => $adjNumber,
                'difference'        => $difference,
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

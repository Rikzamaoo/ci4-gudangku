<?php

namespace App\Commands;

use App\Libraries\InventoryConstants;
use CodeIgniter\CLI\CLI;
use Config\Database;

class StockAuditCommand extends BaseGudangkuCommand
{
    protected $group       = 'Gudangku';
    protected $name        = 'stock:audit';
    protected $description = 'Memverifikasi konsistensi stok produk terhadap log stock_movements dan mendeteksi stok negatif.';
    protected $usage       = 'stock:audit';

    public function run(array $params)
    {
        $db = Database::connect();

        $products = $db->table('products')
            ->select('id, code, name, stock')
            ->where('deleted_at', null)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $movementRows = $db->table('stock_movements')
            ->select('product_id, movement_type, quantity')
            ->get()
            ->getResultArray();

        $ledgerByProduct = [];
        $hasMovement     = [];
        foreach ($movementRows as $mv) {
            $pid    = (int) $mv['product_id'];
            $qty    = (int) $mv['quantity'];
            $mType  = (string) $mv['movement_type'];
            $hasMovement[$pid] = true;

            $isAddition = in_array($mType, [
                InventoryConstants::MOVEMENT_IN,
                InventoryConstants::MOVEMENT_REVERSAL_OUT,
                InventoryConstants::MOVEMENT_OPENING,
                InventoryConstants::MOVEMENT_ADJUSTMENT_IN,
            ], true);

            $ledgerByProduct[$pid] = ($ledgerByProduct[$pid] ?? 0) + ($isAddition ? $qty : -$qty);
        }

        $anomalies = [];
        foreach ($products as $p) {
            $pid         = (int) $p['id'];
            $actualStock = (int) $p['stock'];
            $ledgerStock = (int) ($ledgerByProduct[$pid] ?? 0);
            $issues      = [];

            if ($actualStock < 0) {
                $issues[] = 'Stok negatif';
            }
            if ($actualStock !== $ledgerStock && (isset($hasMovement[$pid]) || $actualStock !== 0)) {
                $issues[] = "Selisih ledger (" . ($actualStock - $ledgerStock) . ')';
            }

            if ($issues !== []) {
                $anomalies[] = [
                    (string) $p['code'],
                    (string) $p['name'],
                    $actualStock,
                    $ledgerStock,
                    implode('; ', $issues),
                ];
            }
        }

        CLI::write('Audit Integritas Stok Gudangku — Diperiksa: ' . count($products) . ' SKU', 'cyan');

        if ($anomalies === []) {
            CLI::write('OK: Seluruh stok produk konsisten dengan riwayat stock_movements dan tidak ada stok negatif.', 'green');

            return EXIT_SUCCESS;
        }

        CLI::table($anomalies, ['SKU', 'Nama Barang', 'Stok Tabel', 'Saldo Ledger', 'Temuan']);
        CLI::error('Ditemukan ' . count($anomalies) . ' produk dengan ketidaksesuaian stok.');

        return EXIT_ERROR;
    }
}

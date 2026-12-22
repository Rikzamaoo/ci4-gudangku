<?php

namespace App\Commands;

use App\Libraries\InventoryConstants;
use CodeIgniter\CLI\CLI;
use Config\Database;

class StockSummaryCommand extends BaseGudangkuCommand
{
    protected $group       = 'Gudangku';
    protected $name        = 'stock:summary';
    protected $description = 'Menampilkan ringkasan stok gudang, nilai persediaan, dan aktivitas transaksi terbaru.';
    protected $usage       = 'stock:summary [--days 30]';
    protected $options     = [
        '--days' => 'Rentang hari ke belakang untuk hitung transaksi masuk/keluar (default: 30).',
    ];

    public function run(array $params)
    {
        $daysRaw = $this->readOption('days', '30');
        if (! ctype_digit((string) $daysRaw) || (int) $daysRaw <= 0) {
            CLI::error('Opsi --days harus berupa bilangan bulat lebih dari 0.');

            return EXIT_ERROR;
        }

        $days      = (int) $daysRaw;
        $sinceDate = date('Y-m-d', strtotime("-{$days} days"));
        $db        = Database::connect();

        $products = $db->table('products')
            ->select('stock, stock_minimum, purchase_price, is_active')
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        $totalSku    = count($products);
        $activeSku   = 0;
        $totalUnits  = 0;
        $totalValue  = 0.0;
        $normalCount = 0;
        $lowCount    = 0;
        $outCount    = 0;

        foreach ($products as $p) {
            $stock    = (int) $p['stock'];
            $min      = (int) $p['stock_minimum'];
            $price    = (float) $p['purchase_price'];
            $isActive = (int) $p['is_active'] === InventoryConstants::STATUS_ACTIVE;

            if ($isActive) {
                $activeSku++;
            }

            $totalUnits += $stock;
            $totalValue += $stock * $price;

            if ($stock <= 0) {
                $outCount++;
            } elseif ($stock <= $min) {
                $lowCount++;
            } else {
                $normalCount++;
            }
        }

        $stockInPosted = (int) $db->table('stock_ins')
            ->where('status', InventoryConstants::TX_STATUS_POSTED)
            ->where('transaction_date >=', $sinceDate)
            ->countAllResults();

        $stockOutPosted = (int) $db->table('stock_outs')
            ->where('status', InventoryConstants::TX_STATUS_POSTED)
            ->where('transaction_date >=', $sinceDate)
            ->countAllResults();

        $movementsCount = (int) $db->table('stock_movements')
            ->where('created_at >=', $sinceDate . ' 00:00:00')
            ->countAllResults();

        CLI::write("Ringkasan Inventaris Gudangku (Periode {$days} hari terakhir)", 'cyan');
        CLI::table([
            ['Total SKU Terdaftar', $totalSku . " ({$activeSku} aktif)"],
            ['Total Unit Stok', number_format($totalUnits, 0, ',', '.') . ' unit'],
            ['Estimasi Nilai Persediaan', 'Rp ' . number_format($totalValue, 0, ',', '.')],
            ['Status Stok Normal', $normalCount . ' SKU'],
            ['Status Low Stock', $lowCount . ' SKU'],
            ['Status Out of Stock', $outCount . ' SKU'],
            ["Transaksi Masuk ({$days}h)", $stockInPosted . ' transaksi posted'],
            ["Transaksi Keluar ({$days}h)", $stockOutPosted . ' transaksi posted'],
            ["Log Pergerakan ({$days}h)", $movementsCount . ' catatan'],
        ], ['Metrik', 'Nilai']);

        return EXIT_SUCCESS;
    }
}

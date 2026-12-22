<?php

namespace App\Commands;

use App\Libraries\InventoryConstants;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class StockLowCommand extends BaseCommand
{
    protected $group       = 'Gudangku';
    protected $name        = 'stock:low';
    protected $description = 'Menampilkan daftar barang dengan stok habis atau menipis (<= stok minimum).';
    protected $usage       = 'stock:low [--status all|low|out]';
    protected $options     = [
        '--status' => 'Filter status stok: all (default), low, atau out.',
    ];

    public function run(array $params)
    {
        $rawStatus = CLI::getOption('status');
        if ($rawStatus === null) {
            foreach ($_SERVER['argv'] ?? [] as $arg) {
                if (is_string($arg) && str_starts_with($arg, '--status=')) {
                    $rawStatus = substr($arg, 9);
                    break;
                }
            }
        }
        $status = strtolower(trim((string) ($rawStatus ?? 'all')));
        if (! in_array($status, ['all', 'low', 'out'], true)) {
            CLI::error('Opsi --status tidak valid. Gunakan: all, low, atau out.');

            return EXIT_ERROR;
        }

        $db      = Database::connect();
        $table   = $db->prefixTable('products');
        $builder = $db->table('products')
            ->select('products.code, products.name, products.stock, products.stock_minimum, units.code as unit_code')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->where('products.deleted_at', null)
            ->where('products.is_active', InventoryConstants::STATUS_ACTIVE);

        if ($status === 'out') {
            $builder->where('products.stock <=', 0);
        } elseif ($status === 'low') {
            $builder->where('products.stock >', 0)
                ->where("{$table}.stock <= {$table}.stock_minimum", null, false);
        } else {
            $builder->where("{$table}.stock <= {$table}.stock_minimum", null, false);
        }

        $rows = $builder
            ->orderBy('products.stock', 'ASC')
            ->orderBy('products.name', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($rows)) {
            CLI::write('Semua stok barang aktif berada di atas batas minimum.', 'green');

            return EXIT_SUCCESS;
        }

        $tableData = [];
        foreach ($rows as $row) {
            $stock       = (int) $row['stock'];
            $statusLabel = $stock <= 0 ? 'HABIS' : 'MENIPIS';
            $tableData[] = [
                (string) $row['code'],
                (string) $row['name'],
                $stock,
                (int) $row['stock_minimum'],
                (string) ($row['unit_code'] ?? '-'),
                $statusLabel,
            ];
        }

        CLI::table($tableData, ['SKU', 'Nama Barang', 'Stok', 'Min', 'Satuan', 'Status']);
        CLI::write('Total ditemukan: ' . count($tableData) . ' barang.', 'yellow');

        return EXIT_SUCCESS;
    }
}

<?php

namespace App\Services;

use App\Libraries\InventoryConstants;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportService
{
    protected BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    /**
     * Ambil dataset dan ringkasan untuk salah satu dari 5 jenis laporan.
     *
     * @param array<string, mixed> $filters
     * @return array{
     *   type: string,
     *   title: string,
     *   columns: array<int, string>,
     *   rows: array<int, array<int, mixed>>,
     *   summary: array<string, int|float|string>
     * }
     */
    public function generateReport(string $type, array $filters): array
    {
        $labels = InventoryConstants::reportLabels();
        if (! isset($labels[$type])) {
            $type = InventoryConstants::REPORT_STOCK;
        }

        return match ($type) {
            InventoryConstants::REPORT_PRODUCTS  => $this->buildProductsReport($filters),
            InventoryConstants::REPORT_STOCK     => $this->buildStockReport($filters),
            InventoryConstants::REPORT_STOCK_IN  => $this->buildStockInReport($filters),
            InventoryConstants::REPORT_STOCK_OUT => $this->buildStockOutReport($filters),
            InventoryConstants::REPORT_MOVEMENTS => $this->buildMovementsReport($filters),
        };
    }

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    protected function buildProductsReport(array $filters): array
    {
        $builder = $this->db->table('products p')
            ->select('p.code, p.name, c.name as category_name, u.code as unit_code, p.purchase_price, p.stock, p.stock_minimum, p.is_active')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->join('units u', 'u.id = p.unit_id', 'left')
            ->where('p.deleted_at', null);

        $this->applyProductFilters($builder, $filters);

        $items   = $builder->orderBy('p.name', 'ASC')->get()->getResultArray();
        $rows    = [];
        $active  = 0;
        $totalAsset = 0.0;

        foreach ($items as $item) {
            $isActive = (int) $item['is_active'] === InventoryConstants::STATUS_ACTIVE;
            if ($isActive) {
                $active++;
            }
            $totalAsset += ((float) $item['purchase_price']) * ((int) $item['stock']);
            $rows[] = [
                $item['code'],
                $item['name'],
                $item['category_name'] ?? '-',
                $item['unit_code'] ?? '-',
                'Rp ' . number_format((float) $item['purchase_price'], 0, ',', '.'),
                (int) $item['stock'],
                (int) $item['stock_minimum'],
                $isActive ? 'Aktif' : 'Nonaktif',
            ];
        }

        return [
            'type'    => InventoryConstants::REPORT_PRODUCTS,
            'title'   => 'Laporan Data Barang',
            'columns' => ['SKU', 'Nama Barang', 'Kategori', 'Satuan', 'Harga Beli', 'Stok', 'Stok Min', 'Status'],
            'rows'    => $rows,
            'summary' => [
                'Total Barang'     => count($items),
                'Barang Aktif'     => $active,
                'Estimasi Nilai'   => 'Rp ' . number_format($totalAsset, 0, ',', '.'),
            ],
        ];
    }

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    protected function buildStockReport(array $filters): array
    {
        $builder = $this->db->table('products p')
            ->select('p.code, p.name, c.name as category_name, u.code as unit_code, p.stock, p.stock_minimum, p.purchase_price')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->join('units u', 'u.id = p.unit_id', 'left')
            ->where('p.deleted_at', null);

        $this->applyProductFilters($builder, $filters);

        $items      = $builder->orderBy('p.stock', 'ASC')->get()->getResultArray();
        $rows       = [];
        $totalUnits = 0;
        $lowCount   = 0;
        $outCount   = 0;

        foreach ($items as $item) {
            $stock = (int) $item['stock'];
            $min   = (int) $item['stock_minimum'];
            $totalUnits += $stock;

            if ($stock <= 0) {
                $statusLabel = 'Out of Stock';
                $outCount++;
            } elseif ($stock <= $min) {
                $statusLabel = 'Low Stock';
                $lowCount++;
            } else {
                $statusLabel = 'Normal';
            }

            $rows[] = [
                $item['code'],
                $item['name'],
                $item['category_name'] ?? '-',
                $item['unit_code'] ?? '-',
                $stock,
                $min,
                $statusLabel,
            ];
        }

        return [
            'type'    => InventoryConstants::REPORT_STOCK,
            'title'   => 'Laporan Stok Terkini',
            'columns' => ['SKU', 'Nama Barang', 'Kategori', 'Satuan', 'Stok Aktual', 'Stok Min', 'Status Stok'],
            'rows'    => $rows,
            'summary' => [
                'Total SKU'        => count($items),
                'Total Unit Stok'  => $totalUnits,
                'Low Stock'        => $lowCount,
                'Out of Stock'     => $outCount,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    protected function buildStockInReport(array $filters): array
    {
        $builder = $this->db->table('stock_in_items si')
            ->select('s.transaction_number, s.transaction_date, s.status, sup.name as supplier_name, p.code as product_code, p.name as product_name, u.code as unit_code, si.quantity, si.purchase_price, usr.name as user_name')
            ->join('stock_ins s', 's.id = si.stock_in_id', 'inner')
            ->join('suppliers sup', 'sup.id = s.supplier_id', 'left')
            ->join('products p', 'p.id = si.product_id', 'inner')
            ->join('units u', 'u.id = p.unit_id', 'left')
            ->join('users usr', 'usr.id = s.user_id', 'left');

        $this->applyDateAndProductFilters($builder, $filters, 's.transaction_date', [
            's.transaction_number',
            'sup.name',
            'p.code',
            'p.name',
        ]);

        $items     = $builder->orderBy('s.transaction_date', 'DESC')->orderBy('s.id', 'DESC')->get()->getResultArray();
        $rows      = [];
        $totalQty  = 0;
        $totalCost = 0.0;

        foreach ($items as $item) {
            $qty      = (int) $item['quantity'];
            $price    = (float) $item['purchase_price'];
            $subtotal = $qty * $price;
            if ($item['status'] === InventoryConstants::TX_STATUS_POSTED) {
                $totalQty  += $qty;
                $totalCost += $subtotal;
            }

            $rows[] = [
                $item['transaction_number'],
                date('d/m/Y', strtotime((string) $item['transaction_date'])),
                $item['supplier_name'] ?? '-',
                $item['product_code'] . ' — ' . $item['product_name'],
                $qty . ' ' . ($item['unit_code'] ?? ''),
                'Rp ' . number_format($price, 0, ',', '.'),
                'Rp ' . number_format($subtotal, 0, ',', '.'),
                $item['status'] === InventoryConstants::TX_STATUS_POSTED ? 'Posted' : 'Reversed',
                $item['user_name'] ?? '-',
            ];
        }

        return [
            'type'    => InventoryConstants::REPORT_STOCK_IN,
            'title'   => 'Laporan Barang Masuk',
            'columns' => ['No. Transaksi', 'Tanggal', 'Supplier', 'Barang', 'Qty', 'Harga Beli', 'Subtotal', 'Status', 'Petugas'],
            'rows'    => $rows,
            'summary' => [
                'Total Baris'       => count($items),
                'Total Qty (Posted)' => $totalQty,
                'Total Nilai Beli'  => 'Rp ' . number_format($totalCost, 0, ',', '.'),
            ],
        ];
    }

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    protected function buildStockOutReport(array $filters): array
    {
        $builder = $this->db->table('stock_out_items so')
            ->select('s.transaction_number, s.transaction_date, s.destination, s.status, p.code as product_code, p.name as product_name, u.code as unit_code, so.quantity, usr.name as user_name')
            ->join('stock_outs s', 's.id = so.stock_out_id', 'inner')
            ->join('products p', 'p.id = so.product_id', 'inner')
            ->join('units u', 'u.id = p.unit_id', 'left')
            ->join('users usr', 'usr.id = s.user_id', 'left');

        $this->applyDateAndProductFilters($builder, $filters, 's.transaction_date', [
            's.transaction_number',
            's.destination',
            'p.code',
            'p.name',
        ]);

        $items    = $builder->orderBy('s.transaction_date', 'DESC')->orderBy('s.id', 'DESC')->get()->getResultArray();
        $rows     = [];
        $totalQty = 0;

        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            if ($item['status'] === InventoryConstants::TX_STATUS_POSTED) {
                $totalQty += $qty;
            }

            $rows[] = [
                $item['transaction_number'],
                date('d/m/Y', strtotime((string) $item['transaction_date'])),
                $item['destination'],
                $item['product_code'] . ' — ' . $item['product_name'],
                $qty . ' ' . ($item['unit_code'] ?? ''),
                $item['status'] === InventoryConstants::TX_STATUS_POSTED ? 'Posted' : 'Reversed',
                $item['user_name'] ?? '-',
            ];
        }

        return [
            'type'    => InventoryConstants::REPORT_STOCK_OUT,
            'title'   => 'Laporan Barang Keluar',
            'columns' => ['No. Transaksi', 'Tanggal', 'Tujuan / Penerima', 'Barang', 'Qty', 'Status', 'Petugas'],
            'rows'    => $rows,
            'summary' => [
                'Total Baris'        => count($items),
                'Total Qty (Posted)' => $totalQty,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    protected function buildMovementsReport(array $filters): array
    {
        $builder = $this->db->table('stock_movements m')
            ->select('m.created_at, m.movement_type, m.quantity, m.balance_after, m.reference_type, m.notes, p.code as product_code, p.name as product_name, u.code as unit_code, usr.name as user_name')
            ->join('products p', 'p.id = m.product_id', 'inner')
            ->join('units u', 'u.id = p.unit_id', 'left')
            ->join('users usr', 'usr.id = m.user_id', 'left');

        if (! empty($filters['date_from'])) {
            $builder->where('m.created_at >=', $filters['date_from'] . ' 00:00:00');
        }
        if (! empty($filters['date_to'])) {
            $builder->where('m.created_at <=', $filters['date_to'] . ' 23:59:59');
        }
        if (! empty($filters['product_id'])) {
            $builder->where('m.product_id', (int) $filters['product_id']);
        }
        if (! empty($filters['category_id'])) {
            $builder->where('p.category_id', (int) $filters['category_id']);
        }
        if (! empty($filters['search'])) {
            $term = trim((string) $filters['search']);
            $builder->groupStart()
                ->like('p.code', $term)
                ->orLike('p.name', $term)
                ->orLike('m.notes', $term)
                ->groupEnd();
        }

        $items       = $builder->orderBy('m.id', 'DESC')->get()->getResultArray();
        $rows        = [];
        $typeLabels  = InventoryConstants::movementLabels();
        $totalInQty  = 0;
        $totalOutQty = 0;

        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            if (in_array($item['movement_type'], [
                InventoryConstants::MOVEMENT_IN,
                InventoryConstants::MOVEMENT_REVERSAL_OUT,
                InventoryConstants::MOVEMENT_OPENING,
                InventoryConstants::MOVEMENT_ADJUSTMENT_IN,
            ], true)) {
                $totalInQty += $qty;
            } else {
                $totalOutQty += $qty;
            }

            $rows[] = [
                date('d/m/Y H:i', strtotime((string) $item['created_at'])),
                $item['product_code'] . ' — ' . $item['product_name'],
                $typeLabels[$item['movement_type']] ?? $item['movement_type'],
                $qty . ' ' . ($item['unit_code'] ?? ''),
                (int) $item['balance_after'],
                $item['user_name'] ?? '-',
                $item['notes'] ?? '-',
            ];
        }

        return [
            'type'    => InventoryConstants::REPORT_MOVEMENTS,
            'title'   => 'Laporan Pergerakan Stok',
            'columns' => ['Waktu', 'Barang', 'Jenis Pergerakan', 'Qty', 'Saldo Akhir', 'Petugas', 'Keterangan'],
            'rows'    => $rows,
            'summary' => [
                'Total Catatan' => count($items),
                'Total Penambahan' => $totalInQty,
                'Total Pengurangan' => $totalOutQty,
            ],
        ];
    }

    /**
     * @param mixed $builder
     * @param array<string, mixed> $filters
     */
    protected function applyProductFilters($builder, array $filters): void
    {
        if (! empty($filters['category_id'])) {
            $builder->where('p.category_id', (int) $filters['category_id']);
        }
        if (! empty($filters['product_id'])) {
            $builder->where('p.id', (int) $filters['product_id']);
        }
        if (! empty($filters['search'])) {
            $term = trim((string) $filters['search']);
            $builder->groupStart()
                ->like('p.code', $term)
                ->orLike('p.name', $term)
                ->groupEnd();
        }
    }

    /**
     * @param mixed                $builder
     * @param array<string, mixed> $filters
     * @param array<int, string>   $searchColumns
     */
    protected function applyDateAndProductFilters($builder, array $filters, string $dateCol, array $searchColumns): void
    {
        if (! empty($filters['date_from'])) {
            $builder->where("{$dateCol} >=", $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $builder->where("{$dateCol} <=", $filters['date_to']);
        }
        if (! empty($filters['product_id'])) {
            $builder->where('p.id', (int) $filters['product_id']);
        }
        if (! empty($filters['category_id'])) {
            $builder->where('p.category_id', (int) $filters['category_id']);
        }
        if (! empty($filters['search'])) {
            $term = trim((string) $filters['search']);
            $builder->groupStart();
            foreach ($searchColumns as $idx => $col) {
                if ($idx === 0) {
                    $builder->like($col, $term);
                } else {
                    $builder->orLike($col, $term);
                }
            }
            $builder->groupEnd();
        }
    }

    /**
     * Render file PDF biner menggunakan Dompdf.
     *
     * @param array<string, mixed> $report
     */
    public function renderPdfBinary(array $report, string $generatedBy, string $periodLabel): string
    {
        $html = view('reports/pdf', [
            'report'      => $report,
            'generatedBy' => $generatedBy,
            'periodLabel' => $periodLabel,
        ]);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', count($report['columns']) > 7 ? 'landscape' : 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /**
     * Render file Excel (.xlsx) biner menggunakan PhpSpreadsheet.
     *
     * @param array<string, mixed> $report
     */
    public function renderExcelBinary(array $report, string $generatedBy, string $periodLabel): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan');

        $colCount = max(1, count($report['columns']));
        $lastCol  = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colCount);

        // Header judul dokumen
        $sheet->setCellValue('A1', 'GUDANGKU WMS — ' . strtoupper((string) $report['title']));
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        $sheet->setCellValue('A2', "Periode: {$periodLabel} | Dicetak oleh: {$generatedBy} | Tanggal: " . date('d/m/Y H:i'));
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->getStyle('A2')->getFont()->setSize(10)->getColor()->setARGB('FF60687C');

        // Header kolom tabel
        $headerRow = 4;
        foreach ($report['columns'] as $colIndex => $colLabel) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
            $sheet->setCellValue("{$colLetter}{$headerRow}", $colLabel);
        }
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF3B4DF0']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Baris data (cegah formula injection untuk string berawalan =, +, -, @, tab, CR)
        $rowNum = $headerRow + 1;
        foreach ($report['rows'] as $row) {
            foreach ($row as $colIndex => $value) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
                if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                    $sheet->setCellValueExplicit(
                        "{$colLetter}{$rowNum}",
                        $value,
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
                } else {
                    $sheet->setCellValue("{$colLetter}{$rowNum}", $value);
                }
            }
            $rowNum++;
        }

        // Ringkasan di bagian bawah
        if (! empty($report['summary'])) {
            $rowNum++;
            $sheet->setCellValue("A{$rowNum}", 'Ringkasan');
            $sheet->getStyle("A{$rowNum}")->getFont()->setBold(true);
            $rowNum++;
            foreach ($report['summary'] as $label => $val) {
                $sheet->setCellValue("A{$rowNum}", $label);
                $sheet->setCellValue("B{$rowNum}", $val);
                $rowNum++;
            }
        }

        foreach (range(1, $colCount) as $idx) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');

        return (string) ob_get_clean();
    }
}

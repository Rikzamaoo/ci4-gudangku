<?php

namespace App\Commands;

use App\Libraries\InventoryConstants;
use App\Services\ReportService;
use CodeIgniter\CLI\CLI;

class ReportExportCommand extends BaseGudangkuCommand
{
    protected $group       = 'Gudangku';
    protected $name        = 'report:export';
    protected $description = 'Mengekspor laporan inventaris ke file PDF atau Excel (.xlsx) melalui terminal.';
    protected $usage       = 'report:export [--type products|stock|stock_in|stock_out|movements] [--format pdf|xlsx] [--from YYYY-MM-DD] [--to YYYY-MM-DD] [--out path]';
    protected $options     = [
        '--type'   => 'Jenis laporan: products, stock (default), stock_in, stock_out, atau movements.',
        '--format' => 'Format file output: pdf (default) atau xlsx.',
        '--from'   => 'Filter tanggal awal (YYYY-MM-DD).',
        '--to'     => 'Filter tanggal akhir (YYYY-MM-DD).',
        '--out'    => 'Path file tujuan (opsional, default ke writable/exports/).',
    ];

    public function run(array $params)
    {
        $type   = strtolower((string) $this->readOption('type', InventoryConstants::REPORT_STOCK));
        $format = strtolower((string) $this->readOption('format', 'pdf'));
        $from   = $this->readOption('from');
        $to     = $this->readOption('to');
        $out    = $this->readOption('out');

        $validTypes = array_keys(InventoryConstants::reportLabels());
        if (! in_array($type, $validTypes, true)) {
            CLI::error('Jenis laporan tidak valid. Gunakan: ' . implode(', ', $validTypes));

            return EXIT_ERROR;
        }

        if (! in_array($format, ['pdf', 'xlsx'], true)) {
            CLI::error('Format tidak valid. Gunakan: pdf atau xlsx.');

            return EXIT_ERROR;
        }

        foreach (['--from' => $from, '--to' => $to] as $flag => $val) {
            if ($val !== null && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
                CLI::error("Format {$flag} harus YYYY-MM-DD.");

                return EXIT_ERROR;
            }
        }

        $filters = [
            'date_from'   => $from ?? '',
            'date_to'     => $to ?? '',
            'category_id' => null,
            'product_id'  => null,
            'search'      => null,
        ];

        $periodLabel = ($from && $to)
            ? date('d/m/Y', strtotime($from)) . ' s.d. ' . date('d/m/Y', strtotime($to))
            : ($from ? 'Mulai ' . date('d/m/Y', strtotime($from)) : ($to ? 'Sampai ' . date('d/m/Y', strtotime($to)) : 'Semua Periode'));

        $reportService = new ReportService();
        $report        = $reportService->generateReport($type, $filters);

        $binary = $format === 'pdf'
            ? $reportService->renderPdfBinary($report, 'CLI Spark', $periodLabel)
            : $reportService->renderExcelBinary($report, 'CLI Spark', $periodLabel);

        if ($out === null) {
            $dir = WRITEPATH . 'exports';
            if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
                CLI::error("Gagal membuat direktori tujuan: {$dir}");

                return EXIT_ERROR;
            }
            $out = $dir . DIRECTORY_SEPARATOR . 'gudangku-' . $type . '-' . date('Ymd-His') . '.' . $format;
        } else {
            $parentDir = dirname($out);
            if (! is_dir($parentDir) && ! mkdir($parentDir, 0755, true) && ! is_dir($parentDir)) {
                CLI::error("Direktori tujuan tidak dapat dibuat: {$parentDir}");

                return EXIT_ERROR;
            }
        }

        if (file_put_contents($out, $binary) === false) {
            CLI::error("Gagal menulis file laporan ke: {$out}");

            return EXIT_ERROR;
        }

        CLI::write("Laporan \"{$report['title']}\" berhasil diekspor (" . count($report['rows']) . ' baris).', 'green');
        CLI::write("File tersimpan di: {$out}");

        return EXIT_SUCCESS;
    }
}

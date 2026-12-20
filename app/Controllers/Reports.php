<?php

namespace App\Controllers;

use App\Libraries\InventoryConstants;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Services\ReportService;

class Reports extends BaseController
{
    protected ReportService $reportService;
    protected CategoryModel $categoryModel;
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->reportService = new ReportService();
        $this->categoryModel = new CategoryModel();
        $this->productModel  = new ProductModel();
    }

    /**
     * @return array{type: string, filters: array<string, mixed>, periodLabel: string}
     */
    protected function extractFilters(): array
    {
        $type = (string) ($this->request->getGet('type') ?: InventoryConstants::REPORT_STOCK);
        if (! array_key_exists($type, InventoryConstants::reportLabels())) {
            $type = InventoryConstants::REPORT_STOCK;
        }

        $dateFrom = trim((string) ($this->request->getGet('date_from') ?? ''));
        $dateTo   = trim((string) ($this->request->getGet('date_to') ?? ''));

        $filters = [
            'date_from'   => $dateFrom,
            'date_to'     => $dateTo,
            'category_id' => $this->request->getGet('category_id'),
            'product_id'  => $this->request->getGet('product_id'),
            'search'      => $this->request->getGet('search'),
        ];

        if ($dateFrom !== '' && $dateTo !== '') {
            $periodLabel = date('d/m/Y', strtotime($dateFrom)) . ' s.d. ' . date('d/m/Y', strtotime($dateTo));
        } elseif ($dateFrom !== '') {
            $periodLabel = 'Mulai ' . date('d/m/Y', strtotime($dateFrom));
        } elseif ($dateTo !== '') {
            $periodLabel = 'Sampai ' . date('d/m/Y', strtotime($dateTo));
        } else {
            $periodLabel = 'Semua Periode';
        }

        return [
            'type'        => $type,
            'filters'     => $filters,
            'periodLabel' => $periodLabel,
        ];
    }

    public function index()
    {
        $ctx    = $this->extractFilters();
        $report = $this->reportService->generateReport($ctx['type'], $ctx['filters']);

        return view('reports/index', [
            'title'         => 'Laporan Inventaris',
            'subtitle'      => 'Rekapitulasi data barang, stok terkini, transaksi masuk/keluar, dan pergerakan stok',
            'breadcrumbs'   => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Laporan Inventaris'],
            ],
            'report'        => $report,
            'report_types'  => InventoryConstants::reportLabels(),
            'active_type'   => $ctx['type'],
            'filters'       => $ctx['filters'],
            'period_label'  => $ctx['periodLabel'],
            'categories'    => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
            'products'      => $this->productModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function printView()
    {
        $ctx    = $this->extractFilters();
        $report = $this->reportService->generateReport($ctx['type'], $ctx['filters']);

        return view('reports/print', [
            'report'      => $report,
            'periodLabel' => $ctx['periodLabel'],
            'generatedBy' => (string) (session()->get('name') ?? 'Pengguna'),
        ]);
    }

    public function exportPdf()
    {
        $ctx    = $this->extractFilters();
        $report = $this->reportService->generateReport($ctx['type'], $ctx['filters']);
        $user   = (string) (session()->get('name') ?? 'Pengguna');

        $pdfBinary = $this->reportService->renderPdfBinary($report, $user, $ctx['periodLabel']);
        $filename  = 'gudangku-' . $ctx['type'] . '-' . date('Ymd-His') . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdfBinary);
    }

    public function exportExcel()
    {
        $ctx    = $this->extractFilters();
        $report = $this->reportService->generateReport($ctx['type'], $ctx['filters']);
        $user   = (string) (session()->get('name') ?? 'Pengguna');

        $xlsxBinary = $this->reportService->renderExcelBinary($report, $user, $ctx['periodLabel']);
        $filename   = 'gudangku-' . $ctx['type'] . '-' . date('Ymd-His') . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($xlsxBinary);
    }
}

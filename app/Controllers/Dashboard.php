<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Master data counts
        $totalProduk = (int) $db->table('products')->where('deleted_at', null)->countAllResults();
        $totalKat    = (int) $db->table('categories')->where('deleted_at', null)->countAllResults();
        $totalSup    = (int) $db->table('suppliers')->where('deleted_at', null)->countAllResults();

        // Total stock units across active products
        $stockRow = $db->table('products')
            ->selectSum('stock', 'total_stock')
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        $totalStokUnit = (int) ($stockRow->total_stock ?? 0);

        // Transaction counts
        $totalMasuk  = (int) $db->table('stock_ins')->where('status', 'posted')->countAllResults();
        $totalKeluar = (int) $db->table('stock_outs')->where('status', 'posted')->countAllResults();

        // Stock status breakdown (BR-05: Normal, Low Stock, Out of Stock)
        $stockNormal = (int) $db->table('products')
            ->where('deleted_at', null)
            ->where('stock > stock_minimum', null, false)
            ->countAllResults();

        $stockLow = (int) $db->table('products')
            ->where('deleted_at', null)
            ->where('stock >', 0)
            ->where('stock <= stock_minimum', null, false)
            ->countAllResults();

        $stockOut = (int) $db->table('products')
            ->where('deleted_at', null)
            ->where('stock <=', 0)
            ->countAllResults();

        // Top 4 low / out-of-stock products for alert card & topbar bell
        $lowStockItems = $db->table('products p')
            ->select('p.id, p.code, p.name, p.stock, p.stock_minimum, u.code as unit_code')
            ->join('units u', 'u.id = p.unit_id', 'left')
            ->where('p.deleted_at', null)
            ->where('p.stock <= p.stock_minimum', null, false)
            ->orderBy('p.stock', 'ASC')
            ->limit(4)
            ->get()
            ->getResultArray();

        // Monthly transaction series (last 7 months) — 2 grouped queries instead of 14
        $startDate  = date('Y-m-01', strtotime('-6 months'));
        $monthNames = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $inRows = $db->table('stock_ins')
            ->select("DATE_FORMAT(transaction_date, '%Y-%m') as ym, COUNT(*) as total", false)
            ->where('status', 'posted')
            ->where('transaction_date >=', $startDate)
            ->groupBy("DATE_FORMAT(transaction_date, '%Y-%m')", false)
            ->get()
            ->getResultArray();
        $inMap = array_column($inRows, 'total', 'ym');

        $outRows = $db->table('stock_outs')
            ->select("DATE_FORMAT(transaction_date, '%Y-%m') as ym, COUNT(*) as total", false)
            ->where('status', 'posted')
            ->where('transaction_date >=', $startDate)
            ->groupBy("DATE_FORMAT(transaction_date, '%Y-%m')", false)
            ->get()
            ->getResultArray();
        $outMap = array_column($outRows, 'total', 'ym');

        $labels    = [];
        $inSeries  = [];
        $outSeries = [];

        for ($i = 6; $i >= 0; $i--) {
            $ts       = strtotime("-{$i} months");
            $ym       = date('Y-m', $ts);
            $month    = (int) date('n', $ts);
            $labels[]    = $monthNames[$month];
            $inSeries[]  = (int) ($inMap[$ym] ?? 0);
            $outSeries[] = (int) ($outMap[$ym] ?? 0);
        }

        // Top categories by product count (for right-bottom distribution card)
        $topCategories = $db->table('categories c')
            ->select('c.name, COUNT(p.id) as product_count')
            ->join('products p', 'p.category_id = c.id AND p.deleted_at IS NULL', 'left')
            ->where('c.deleted_at', null)
            ->groupBy('c.id')
            ->orderBy('product_count', 'DESC')
            ->limit(4)
            ->get()
            ->getResultArray();

        // Recent stock movements (for Aktivitas Terbaru card)
        $recentMovements = [];
        if ($db->tableExists('stock_movements')) {
            $recentMovements = $db->table('stock_movements m')
                ->select('m.id, m.movement_type, m.quantity, m.balance_after, m.created_at, p.code as product_code, p.name as product_name, u.code as unit_code, usr.name as user_name')
                ->join('products p', 'p.id = m.product_id', 'left')
                ->join('units u', 'u.id = p.unit_id', 'left')
                ->join('users usr', 'usr.id = m.user_id', 'left')
                ->orderBy('m.id', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray();
        }

        $data = [
            'title'           => 'Dashboard Inventaris',
            'subtitle'        => 'Ringkasan stok dan pergerakan barang gudang',
            'totalStokUnit'   => $totalStokUnit,
            'totalProduk'     => $totalProduk,
            'totalKat'        => $totalKat,
            'totalSup'        => $totalSup,
            'totalMasuk'      => $totalMasuk,
            'totalKeluar'     => $totalKeluar,
            'stockNormal'     => $stockNormal,
            'stockLow'        => $stockLow,
            'stockOut'        => $stockOut,
            'lowStockItems'   => $lowStockItems,
            'topCategories'   => $topCategories,
            'recentMovements' => $recentMovements,
            'monthlyChart'    => [
                'labels'   => $labels,
                'stockIn'  => $inSeries,
                'stockOut' => $outSeries,
            ],
        ];

        return view('dashboard/index', $data);
    }
}

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $totalSkuSafe = max(1, (int) $totalProduk);
    $pctNormal    = $totalProduk > 0 ? round(($stockNormal / $totalSkuSafe) * 100) : 0;
    $pctLow       = $totalProduk > 0 ? round(($stockLow / $totalSkuSafe) * 100) : 0;
    $pctOut       = $totalProduk > 0 ? round(($stockOut / $totalSkuSafe) * 100) : 0;
?>

<div class="row g-3">
    <!-- Left 8 Columns: 2x2 KPI Bento + Grouped Pill-Bar Chart -->
    <div class="col-12 col-xl-8">
        <div class="row g-3">
            <!-- Hero KPI Card (Cobalt Blue) -->
            <div class="col-12 col-sm-6">
                <a href="<?= site_url('/stock') ?>" class="text-decoration-none d-block h-100">
                    <div class="gk-kpi-hero h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="gk-kpi-icon">
                                <i class="bi bi-boxes"></i>
                            </span>
                            <span class="gk-pill gk-pill-success-bright">
                                <?= number_format((int) $totalProduk, 0, ',', '.') ?> SKU
                            </span>
                        </div>
                        <div class="gk-kpi-label">Total Stok Unit</div>
                        <div class="d-flex align-items-baseline gap-2 flex-wrap">
                            <span class="gk-kpi-value"><?= number_format((int) $totalStokUnit, 0, ',', '.') ?></span>
                            <span class="gk-kpi-sub">Unit tersedia di gudang</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- KPI Card 2: Jenis Barang -->
            <div class="col-12 col-sm-6">
                <a href="<?= site_url('/products') ?>" class="text-decoration-none d-block h-100">
                    <div class="gk-card gk-kpi-card gk-card-interactive h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="gk-kpi-icon">
                                <i class="bi bi-box-seam"></i>
                            </span>
                            <span class="gk-pill gk-pill-success">
                                <?= (int) $totalKat ?> Kategori
                            </span>
                        </div>
                        <div class="gk-kpi-label">Total Jenis Barang</div>
                        <div class="d-flex align-items-baseline gap-2 flex-wrap">
                            <span class="gk-kpi-value"><?= number_format((int) $totalProduk, 0, ',', '.') ?></span>
                            <span class="gk-kpi-sub">Produk aktif terdaftar</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- KPI Card 3: Barang Masuk -->
            <div class="col-12 col-sm-6">
                <a href="<?= site_url('/stock-in') ?>" class="text-decoration-none d-block h-100">
                    <div class="gk-card gk-kpi-card gk-card-interactive h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="gk-kpi-icon">
                                <i class="bi bi-box-arrow-in-down"></i>
                            </span>
                            <span class="gk-pill gk-pill-success">
                                Penerimaan
                            </span>
                        </div>
                        <div class="gk-kpi-label">Barang Masuk</div>
                        <div class="d-flex align-items-baseline gap-2 flex-wrap">
                            <span class="gk-kpi-value"><?= number_format((int) $totalMasuk, 0, ',', '.') ?></span>
                            <span class="gk-kpi-sub"><?= (int) $totalSup ?> Supplier terdaftar</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- KPI Card 4: Barang Keluar -->
            <div class="col-12 col-sm-6">
                <a href="<?= site_url('/stock-out') ?>" class="text-decoration-none d-block h-100">
                    <div class="gk-card gk-kpi-card gk-card-interactive h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="gk-kpi-icon">
                                <i class="bi bi-box-arrow-up"></i>
                            </span>
                            <span class="gk-pill gk-pill-neutral">
                                Pengeluaran
                            </span>
                        </div>
                        <div class="gk-kpi-label">Barang Keluar</div>
                        <div class="d-flex align-items-baseline gap-2 flex-wrap">
                            <span class="gk-kpi-value"><?= number_format((int) $totalKeluar, 0, ',', '.') ?></span>
                            <span class="gk-kpi-sub">Transaksi pengeluaran</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Grouped Pill-Bar Chart Card -->
        <div class="gk-card mt-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-1">Pergerakan Transaksi</h2>
                    <p class="small text-secondary mb-0">Perbandingan transaksi barang masuk dan keluar</p>
                </div>
                <select id="gkChartPeriod" class="gk-filter-select" aria-label="Pilih rentang grafik">
                    <option value="7m" selected>7 Bulan Terakhir</option>
                    <option value="3m">3 Bulan Terakhir</option>
                </select>
            </div>

            <div class="d-flex align-items-center gap-4 mb-3 small">
                <span class="d-inline-flex align-items-center gap-2 text-secondary">
                    <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: var(--gk-chart-muted);"></span>
                    Barang Keluar
                </span>
                <span class="d-inline-flex align-items-center gap-2 text-secondary">
                    <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: var(--gk-primary);"></span>
                    Barang Masuk
                </span>
            </div>

            <div style="position: relative; height: 245px;">
                <canvas
                    id="gkTransactionsChart"
                    role="img"
                    aria-label="Grafik batang perbandingan transaksi barang masuk dan barang keluar selama 7 bulan terakhir"
                ></canvas>
            </div>
        </div>
    </div>

    <!-- Right 4 Columns: Radial Stock Statistic + Minimum Stock / Category Card -->
    <div class="col-12 col-xl-4">
        <!-- Concentric Radial Arc Card -->
        <div class="gk-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h2 class="h6 fw-bold mb-1">Statistik Status Stok</h2>
                    <p class="small text-secondary mb-0">Pantau ketersediaan SKU aktif</p>
                </div>
                <a href="<?= site_url('/stock') ?>" class="gk-btn gk-btn-subtle gk-btn-sm">Detail</a>
            </div>

            <div class="d-flex align-items-center justify-content-between gap-3 my-3">
                <div style="position: relative; width: 145px; height: 145px; flex-shrink: 0;">
                    <canvas
                        id="gkStockRadialChart"
                        role="img"
                        aria-label="Grafik radial status stok: <?= (int) $stockNormal ?> normal, <?= (int) $stockLow ?> stok menipis, <?= (int) $stockOut ?> stok habis"
                    ></canvas>
                </div>
                <div class="flex-grow-1">
                    <div class="gk-kpi-value" style="font-size: 1.85rem;">
                        <?= number_format((int) $totalProduk, 0, ',', '.') ?>
                    </div>
                    <div class="small text-secondary mb-2">Total Produk</div>
                    <span class="gk-pill gk-pill-success"><?= $pctNormal ?>% Aman</span>
                </div>
            </div>

            <div class="d-flex flex-column gap-1 mt-2">
                <div class="gk-stat-row">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gk-stat-row-icon" style="color: var(--gk-primary);" aria-hidden="true"><i class="bi bi-check2-circle"></i></span>
                        <span class="small fw-medium">Stok Normal</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold small tabular-nums"><?= (int) $stockNormal ?></span>
                        <span class="gk-pill gk-pill-success"><?= $pctNormal ?>%</span>
                    </div>
                </div>

                <div class="gk-stat-row">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gk-stat-row-icon" style="color: var(--gk-warning-icon);" aria-hidden="true"><i class="bi bi-exclamation-circle"></i></span>
                        <span class="small fw-medium">Low Stock</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold small tabular-nums"><?= (int) $stockLow ?></span>
                        <span class="gk-pill gk-pill-warning"><?= $pctLow ?>%</span>
                    </div>
                </div>

                <div class="gk-stat-row">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gk-stat-row-icon" style="color: var(--gk-danger);" aria-hidden="true"><i class="bi bi-x-circle"></i></span>
                        <span class="small fw-medium">Out of Stock</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold small tabular-nums"><?= (int) $stockOut ?></span>
                        <span class="gk-pill gk-pill-danger"><?= $pctOut ?>%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Right Card: Minimum Stock Alert or Category Breakdown -->
        <div class="gk-card mt-3">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-1">
                        <?= !empty($lowStockItems) ? 'Daftar Stok Minimum' : 'Distribusi Kategori' ?>
                    </h2>
                    <p class="small text-secondary mb-0">
                        <?= !empty($lowStockItems) ? 'Barang perlu segera restock' : 'Sebaran produk per kategori' ?>
                    </p>
                </div>
                <a href="<?= site_url(!empty($lowStockItems) ? '/stock' : '/categories') ?>" class="gk-btn gk-btn-subtle gk-btn-sm">
                    Lihat
                </a>
            </div>

            <?php if (!empty($lowStockItems)): ?>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($lowStockItems as $item): ?>
                        <div class="gk-stat-row">
                            <div class="text-truncate pe-2">
                                <div class="small fw-semibold text-truncate"><?= esc($item['name']) ?></div>
                                <div class="text-muted" style="font-size: 0.72rem;">
                                    Min: <?= (int) $item['stock_minimum'] ?> <?= esc($item['unit_code'] ?? '') ?>
                                </div>
                            </div>
                            <span class="gk-pill <?= ((int) $item['stock'] <= 0) ? 'gk-pill-danger' : 'gk-pill-warning' ?>">
                                <?= (int) $item['stock'] ?> <?= esc($item['unit_code'] ?? '') ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php elseif (!empty($topCategories)): ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($topCategories as $cat): ?>
                        <?php $barPct = $totalProduk > 0 ? min(100, round(((int) $cat['product_count'] / $totalSkuSafe) * 100)) : 0; ?>
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-medium"><?= esc($cat['name']) ?></span>
                                <span class="text-secondary tabular-nums"><?= (int) $cat['product_count'] ?> SKU</span>
                            </div>
                            <div class="progress" style="height: 6px; background: var(--gk-border-subtle); border-radius: 999px;">
                                <div
                                    class="progress-bar"
                                    role="progressbar"
                                    aria-label="Persentase produk kategori <?= esc($cat['name']) ?>"
                                    aria-valuenow="<?= $barPct ?>"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    style="width: <?= $barPct ?>%; background: var(--gk-primary); border-radius: 999px;"
                                ></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <?= view('layouts/partials/empty_state', [
                    'emptyIcon'  => 'bi-inbox',
                    'emptyTitle' => 'Belum ada data barang',
                    'emptyDesc'  => 'Tambahkan kategori dan produk untuk melihat ringkasan stok.',
                ], ['saveData' => false]) ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Aktivitas Terbaru -->
<div class="gk-card mt-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-1">Aktivitas Pergerakan Stok Terbaru</h2>
            <p class="small text-secondary mb-0">5 mutasi stok terakhir dari transaksi masuk, keluar, reversal, dan adjustment</p>
        </div>
        <a href="<?= site_url('/stock/history') ?>" class="gk-btn gk-btn-subtle gk-btn-sm">
            <span>Semua Riwayat</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>

    <?php if (! empty($recentMovements)): ?>
        <?php $mvLabels = \App\Libraries\InventoryConstants::movementLabels(); ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Waktu</th>
                        <th scope="col">Barang</th>
                        <th scope="col">Jenis</th>
                        <th scope="col" class="text-end">Perubahan</th>
                        <th scope="col" class="text-end">Saldo Akhir</th>
                        <th scope="col">Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMovements as $mv): ?>
                        <?php
                            $mType  = (string) $mv['movement_type'];
                            $isPlus = in_array($mType, ['in', 'reversal_out', 'opening', 'adjustment_in'], true);
                            $label  = $mvLabels[$mType] ?? $mType;
                        ?>
                        <tr>
                            <td class="tabular-nums small text-nowrap"><?= date('d/m/Y H:i', strtotime((string) $mv['created_at'])) ?></td>
                            <td>
                                <span class="fw-semibold"><?= esc($mv['product_name'] ?? '-') ?></span>
                                <span class="text-muted font-mono-code small ms-1"><?= esc($mv['product_code'] ?? '') ?></span>
                            </td>
                            <td>
                                <span class="gk-pill <?= $isPlus ? 'gk-pill-success' : 'gk-pill-warning' ?>"><?= esc($label) ?></span>
                            </td>
                            <td class="text-end tabular-nums fw-bold text-nowrap" style="color: <?= $isPlus ? 'var(--gk-success)' : 'var(--gk-danger)' ?>;">
                                <?= $isPlus ? '+' : '-' ?><?= number_format((int) $mv['quantity'], 0, ',', '.') ?>
                                <span class="fw-normal text-muted small"><?= esc($mv['unit_code'] ?? '') ?></span>
                            </td>
                            <td class="text-end tabular-nums fw-semibold"><?= number_format((int) $mv['balance_after'], 0, ',', '.') ?></td>
                            <td class="small text-secondary"><?= esc($mv['user_name'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'  => 'bi-clock-history',
            'emptyTitle' => 'Belum ada aktivitas stok',
            'emptyDesc'  => 'Aktivitas akan muncul otomatis setelah ada transaksi barang masuk, keluar, atau penyesuaian stok.',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<!-- Chart Data Payloads -->
<script type="application/json" id="gkChartData"><?= json_encode($monthlyChart) ?></script>
<script type="application/json" id="gkRadialData"><?= json_encode([
    'normal' => (int) $stockNormal,
    'low'    => (int) $stockLow,
    'out'    => (int) $stockOut,
]) ?></script>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="<?= base_url('assets/js/dashboard-charts.js') ?>"></script>
<?= $this->endSection() ?>

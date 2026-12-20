<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $hasFilter         = ! empty($search) || ! empty($category_filter) || ! empty($stock_status_filter);
    $stockStatusFilter = (string) ($stock_status_filter ?? '');
?>

<!-- Ringkasan Status Stok -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <a href="<?= site_url('/stock') ?>" class="text-decoration-none d-block h-100">
            <div class="gk-card gk-card-interactive h-100">
                <div class="small text-secondary fw-medium mb-1">Total SKU Terdaftar</div>
                <div class="gk-kpi-value" style="font-size: 1.75rem;"><?= number_format((int) $summary['total'], 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Seluruh produk aktif &amp; nonaktif</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= site_url('/stock?stock_status=normal') ?>" class="text-decoration-none d-block h-100">
            <div class="gk-card gk-card-interactive h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-secondary fw-medium">Stok Normal</span>
                    <span class="gk-pill gk-pill-success">Aman</span>
                </div>
                <div class="gk-kpi-value" style="font-size: 1.75rem; color: var(--gk-primary);"><?= number_format((int) $summary['normal'], 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Di atas batas minimum</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= site_url('/stock?stock_status=low') ?>" class="text-decoration-none d-block h-100">
            <div class="gk-card gk-card-interactive h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-secondary fw-medium">Low Stock</span>
                    <span class="gk-pill gk-pill-warning">Menipis</span>
                </div>
                <div class="gk-kpi-value" style="font-size: 1.75rem; color: var(--gk-warning-icon);"><?= number_format((int) $summary['low'], 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Perlu segera restock</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= site_url('/stock?stock_status=out') ?>" class="text-decoration-none d-block h-100">
            <div class="gk-card gk-card-interactive h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-secondary fw-medium">Out of Stock</span>
                    <span class="gk-pill gk-pill-danger">Habis</span>
                </div>
                <div class="gk-kpi-value" style="font-size: 1.75rem; color: var(--gk-danger);"><?= number_format((int) $summary['out'], 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Stok sama dengan nol</div>
            </div>
        </a>
    </div>
</div>

<!-- Tab Navigasi Modul Stok -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('/stock') ?>" class="gk-btn gk-btn-primary gk-btn-sm">
            <i class="bi bi-activity" aria-hidden="true"></i>
            <span>Monitoring Stok</span>
        </a>
        <a href="<?= site_url('/stock/history') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
            <i class="bi bi-clock-history" aria-hidden="true"></i>
            <span>Riwayat Pergerakan</span>
        </a>
        <?php if (is_admin()): ?>
            <a href="<?= site_url('/stock/adjustments') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
                <i class="bi bi-sliders" aria-hidden="true"></i>
                <span>Penyesuaian Stok</span>
            </a>
        <?php endif; ?>
    </div>
    <div class="text-muted small">
        Perubahan stok hanya diproses melalui Barang Masuk, Barang Keluar, atau Penyesuaian Stok.
    </div>
</div>

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/stock') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari SKU atau nama barang..."
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari SKU atau nama barang"
                >
            </div>

            <select name="category" class="gk-filter-select" style="min-height: 44px;" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ((string) ($category_filter ?? '') === (string) $cat['id']) ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="stock_status" class="gk-filter-select" style="min-height: 44px;" aria-label="Filter status stok">
                <option value="">Semua Status Stok</option>
                <option value="normal" <?= ($stockStatusFilter === 'normal') ? 'selected' : '' ?>>Normal</option>
                <option value="low" <?= ($stockStatusFilter === 'low') ? 'selected' : '' ?>>Low Stock</option>
                <option value="out" <?= ($stockStatusFilter === 'out') ? 'selected' : '' ?>>Out of Stock</option>
            </select>

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-funnel" aria-hidden="true"></i>
                <span>Filter</span>
            </button>

            <?php if ($hasFilter): ?>
                <a href="<?= site_url('/stock') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (! empty($products)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">SKU</th>
                        <th scope="col">Nama Barang</th>
                        <th scope="col">Kategori</th>
                        <th scope="col" class="text-end">Stok Saat Ini</th>
                        <th scope="col" class="text-end">Stok Minimum</th>
                        <th scope="col">Status Stok</th>
                        <th scope="col" class="text-end" style="width: 120px;">Riwayat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $row): ?>
                        <?php
                            $stock    = (int) $row['stock'];
                            $stockMin = (int) $row['stock_minimum'];
                            $unitCode = $row['unit_code'] ?? $row['unit_name'] ?? '';

                            if ($stock <= 0) {
                                $pillClass = 'gk-pill-danger';
                                $label     = 'Out of Stock';
                            } elseif ($stock <= $stockMin) {
                                $pillClass = 'gk-pill-warning';
                                $label     = 'Low Stock';
                            } else {
                                $pillClass = 'gk-pill-success';
                                $label     = 'Normal';
                            }
                        ?>
                        <tr>
                            <td><span class="gk-code-pill"><?= esc($row['code']) ?></span></td>
                            <td>
                                <a href="<?= site_url('/products/show/' . $row['id']) ?>" class="fw-semibold text-dark text-decoration-none">
                                    <?= esc($row['name']) ?>
                                </a>
                            </td>
                            <td class="text-secondary"><?= esc($row['category_name'] ?? '-') ?></td>
                            <td class="text-end tabular-nums text-nowrap">
                                <strong style="font-size: 1rem;"><?= number_format($stock, 0, ',', '.') ?></strong>
                                <span class="text-muted small"><?= esc($unitCode) ?></span>
                            </td>
                            <td class="text-end tabular-nums text-secondary text-nowrap">
                                <?= number_format($stockMin, 0, ',', '.') ?> <?= esc($unitCode) ?>
                            </td>
                            <td>
                                <span class="gk-pill <?= $pillClass ?>">
                                    <span class="gk-pill-dot" aria-hidden="true"></span>
                                    <?= $label ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a
                                    href="<?= site_url('/stock/history?product_id=' . $row['id']) ?>"
                                    class="gk-btn gk-btn-subtle gk-btn-sm"
                                >
                                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                                    <span>Log</span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= view('layouts/partials/pagination_footer', [
            'pager'        => $pager,
            'currentCount' => count($products),
            'entityLabel'  => 'barang',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-activity',
            'emptyTitle'       => $hasFilter ? 'Barang tidak ditemukan' : 'Belum ada data barang',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada barang yang cocok dengan filter kategori, status stok, atau kata kunci.'
                : 'Tambahkan data barang terlebih dahulu untuk memantau status stok gudang.',
            'emptyActionUrl'   => $hasFilter ? site_url('/stock') : (is_admin() ? site_url('/products/new') : null),
            'emptyActionLabel' => $hasFilter ? 'Reset Filter' : (is_admin() ? 'Tambah Produk' : null),
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-plus-lg',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

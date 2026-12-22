<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $queryParams = http_build_query([
        'type'        => $active_type,
        'date_from'   => $filters['date_from'] ?? '',
        'date_to'     => $filters['date_to'] ?? '',
        'category_id' => $filters['category_id'] ?? '',
        'product_id'  => $filters['product_id'] ?? '',
        'search'      => $filters['search'] ?? '',
    ]);
    $hasDateFilter = in_array($active_type, ['stock_in', 'stock_out', 'movements'], true);
?>

<!-- Tab Jenis Laporan -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach ($report_types as $typeKey => $typeLabel): ?>
        <a
            href="<?= site_url('/reports?type=' . urlencode($typeKey)) ?>"
            class="gk-btn gk-btn-sm <?= ($active_type === $typeKey) ? 'gk-btn-primary' : 'gk-btn-outline' ?>"
        >
            <span><?= esc($typeLabel) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<!-- Filter & Tombol Export -->
<div class="gk-card mb-3">
    <form method="get" action="<?= site_url('/reports') ?>" class="row g-2 align-items-end">
        <input type="hidden" name="type" value="<?= esc($active_type) ?>">

        <div class="col-12 col-md-3">
            <label for="repSearch" class="gk-label">Pencarian</label>
            <input
                type="text"
                id="repSearch"
                name="search"
                class="form-control gk-input"
                placeholder="SKU, nama barang, no. transaksi"
                value="<?= esc($filters['search'] ?? '') ?>"
            >
        </div>

        <div class="col-12 col-md-3">
            <label for="repCategory" class="gk-label">Kategori</label>
            <select id="repCategory" name="category_id" class="form-select gk-select">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ((string) ($filters['category_id'] ?? '') === (string) $cat['id']) ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12 col-md-3">
            <label for="repProduct" class="gk-label">Barang</label>
            <select id="repProduct" name="product_id" class="form-select gk-select">
                <option value="">Semua Barang</option>
                <?php foreach ($products as $prod): ?>
                    <option value="<?= (int) $prod['id'] ?>" <?= ((string) ($filters['product_id'] ?? '') === (string) $prod['id']) ? 'selected' : '' ?>>
                        <?= esc($prod['code']) ?> — <?= esc($prod['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($hasDateFilter): ?>
            <div class="col-6 col-md-3">
                <label for="repDateFrom" class="gk-label">Dari Tanggal</label>
                <input type="date" id="repDateFrom" name="date_from" class="form-control gk-input" value="<?= esc($filters['date_from'] ?? '') ?>">
            </div>
            <div class="col-6 col-md-3">
                <label for="repDateTo" class="gk-label">Sampai Tanggal</label>
                <input type="date" id="repDateTo" name="date_to" class="form-control gk-input" value="<?= esc($filters['date_to'] ?? '') ?>">
            </div>
        <?php endif; ?>

        <div class="col-12 col-md-auto d-flex flex-wrap gap-2 mt-2 mt-md-0">
            <button type="submit" class="gk-btn gk-btn-primary">
                <i class="bi bi-funnel" aria-hidden="true"></i>
                <span>Terapkan</span>
            </button>
            <a href="<?= site_url('/reports?type=' . urlencode($active_type)) ?>" class="gk-btn gk-btn-outline">Reset</a>
        </div>
    </form>
</div>

<!-- Ringkasan Laporan -->
<?php if (! empty($report['summary'])): ?>
    <div class="row g-3 mb-3">
        <?php foreach ($report['summary'] as $label => $value): ?>
            <div class="col-6 col-md-3">
                <div class="gk-card h-100">
                    <div class="small text-secondary fw-medium mb-1"><?= esc($label) ?></div>
                    <div class="gk-kpi-value tabular-nums" style="font-size: 1.45rem;">
                        <?= is_int($value) ? number_format($value, 0, ',', '.') : esc((string) $value) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Tabel Data Laporan + Aksi Export -->
<div class="gk-card">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
        <div>
            <h2 class="h6 fw-semibold mb-1"><?= esc($report['title']) ?></h2>
            <p class="small text-secondary mb-0">Periode: <?= esc($period_label) ?></p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('/reports/print?' . $queryParams) ?>" target="_blank" rel="noopener" class="gk-btn gk-btn-subtle gk-btn-sm">
                <i class="bi bi-printer" aria-hidden="true"></i>
                <span>Cetak</span>
            </a>
            <a href="<?= site_url('/reports/export-pdf?' . $queryParams) ?>" class="gk-btn gk-btn-outline gk-btn-sm" data-no-pjax>
                <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                <span>Export PDF</span>
            </a>
            <a href="<?= site_url('/reports/export-excel?' . $queryParams) ?>" class="gk-btn gk-btn-primary gk-btn-sm" data-no-pjax>
                <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i>
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    <?php if (! empty($report['rows'])): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <?php foreach ($report['columns'] as $col): ?>
                            <th scope="col"><?= esc($col) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($row as $cell): ?>
                                <td class="tabular-nums"><?= esc((string) $cell) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'  => 'bi-file-earmark-bar-graph',
            'emptyTitle' => 'Tidak ada data pada filter ini',
            'emptyDesc'  => 'Ubah rentang tanggal, kategori, atau kata kunci untuk menampilkan data laporan.',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

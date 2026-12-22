<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $hasFilter     = ! empty($product_filter) || ! empty($type_filter) || ! empty($date_from) || ! empty($date_to) || ! empty($search);
    $productFilter = (string) ($product_filter ?? '');
    $typeFilter    = (string) ($type_filter ?? '');
?>

<!-- Tab Navigasi Modul Stok -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/stock') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-activity" aria-hidden="true"></i>
        <span>Monitoring Stok</span>
    </a>
    <a href="<?= site_url('/stock/history') ?>" class="gk-btn gk-btn-primary gk-btn-sm">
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

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/stock/history') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari SKU, barang, catatan"
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari riwayat pergerakan stok"
                >
            </div>

            <select name="product_id" class="gk-filter-select" style="min-height: 44px; max-width: 220px;" aria-label="Filter barang">
                <option value="">Semua Barang</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= (int) $p['id'] ?>" <?= ($productFilter === (string) $p['id']) ? 'selected' : '' ?>>
                        <?= esc($p['code']) ?> — <?= esc($p['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="movement_type" class="gk-filter-select" style="min-height: 44px;" aria-label="Filter jenis pergerakan">
                <option value="">Semua Jenis</option>
                <?php foreach ($movement_labels as $key => $label): ?>
                    <option value="<?= esc($key) ?>" <?= ($typeFilter === $key) ? 'selected' : '' ?>>
                        <?= esc($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input
                type="date"
                name="date_from"
                class="form-control gk-input"
                style="max-width: 160px;"
                value="<?= esc($date_from ?? '') ?>"
                aria-label="Dari tanggal"
            >

            <input
                type="date"
                name="date_to"
                class="form-control gk-input"
                style="max-width: 160px;"
                value="<?= esc($date_to ?? '') ?>"
                aria-label="Sampai tanggal"
            >

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-funnel" aria-hidden="true"></i>
                <span>Filter</span>
            </button>

            <?php if ($hasFilter): ?>
                <a href="<?= site_url('/stock/history') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>

        <?php
            $exportQuery = array_filter([
                'product_id'    => $productFilter,
                'movement_type' => $typeFilter,
                'date_from'     => $date_from ?? '',
                'date_to'       => $date_to ?? '',
                'search'        => $search ?? '',
            ], static fn ($v) => $v !== null && $v !== '');
            $exportUrl = site_url('/stock/history/export-csv') . (! empty($exportQuery) ? '?' . http_build_query($exportQuery) : '');
        ?>
        <a href="<?= esc($exportUrl) ?>" class="gk-btn gk-btn-outline" data-no-pjax>
            <i class="bi bi-download" aria-hidden="true"></i>
            <span>Export CSV</span>
        </a>
    </div>

    <?php if (! empty($movements)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Waktu</th>
                        <th scope="col">Barang</th>
                        <th scope="col">Jenis Pergerakan</th>
                        <th scope="col" class="text-end">Perubahan</th>
                        <th scope="col" class="text-end">Stok Akhir</th>
                        <th scope="col">Sumber</th>
                        <th scope="col">Petugas</th>
                        <th scope="col">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movements as $row): ?>
                        <?php
                            $mType  = (string) $row['movement_type'];
                            $isPlus = in_array($mType, ['in', 'reversal_out', 'opening', 'adjustment_in'], true);
                            $label  = $movement_labels[$mType] ?? $mType;
                            $refUrl = null;
                            if ($row['reference_type'] === 'stock_in') {
                                $refUrl = site_url('/stock-in/show/' . $row['reference_id']);
                            } elseif ($row['reference_type'] === 'stock_out') {
                                $refUrl = site_url('/stock-out/show/' . $row['reference_id']);
                            } elseif ($row['reference_type'] === 'stock_adjustment') {
                                $refUrl = is_admin() ? site_url('/stock/adjustments') : null;
                            }
                        ?>
                        <tr>
                            <td class="tabular-nums small text-nowrap">
                                <?= date('d/m/Y H:i', strtotime((string) $row['created_at'])) ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= esc($row['product_name']) ?></div>
                                <div class="text-muted font-mono-code small"><?= esc($row['product_code']) ?></div>
                            </td>
                            <td>
                                <span class="gk-pill <?= $isPlus ? 'gk-pill-success' : 'gk-pill-warning' ?>">
                                    <?= esc($label) ?>
                                </span>
                            </td>
                            <td class="text-end tabular-nums fw-semibold text-nowrap" style="color: <?= $isPlus ? 'var(--gk-success)' : 'var(--gk-danger)' ?>;">
                                <?= $isPlus ? '+' : '-' ?><?= number_format((int) $row['quantity'], 0, ',', '.') ?>
                                <span class="fw-normal text-muted small"><?= esc($row['unit_code'] ?? '') ?></span>
                            </td>
                            <td class="text-end tabular-nums fw-semibold text-nowrap">
                                <?= number_format((int) $row['balance_after'], 0, ',', '.') ?>
                            </td>
                            <td class="small text-nowrap">
                                <?php if ($refUrl): ?>
                                    <a href="<?= $refUrl ?>" class="text-decoration-none fw-medium" style="color: var(--gk-primary);">
                                        <?= esc($row['reference_type']) ?> #<?= (int) $row['reference_id'] ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted"><?= esc($row['reference_type']) ?> #<?= (int) $row['reference_id'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-secondary"><?= esc($row['user_name'] ?? '-') ?></td>
                            <td class="small text-secondary"><?= esc($row['notes'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= view('layouts/partials/pagination_footer', [
            'pager'        => $pager,
            'currentCount' => count($movements),
            'entityLabel'  => 'pergerakan stok',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-clock-history',
            'emptyTitle'       => $hasFilter ? 'Riwayat tidak ditemukan' : 'Belum ada pergerakan stok',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada catatan pergerakan stok yang cocok dengan filter yang dipilih.'
                : 'Setiap transaksi barang masuk, barang keluar, reversal, dan penyesuaian stok akan tercatat otomatis di sini.',
            'emptyActionUrl'   => $hasFilter ? site_url('/stock/history') : site_url('/stock'),
            'emptyActionLabel' => $hasFilter ? 'Reset Filter' : 'Kembali ke Monitoring',
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-arrow-left',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

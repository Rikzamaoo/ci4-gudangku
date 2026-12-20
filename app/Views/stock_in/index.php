<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $hasFilter = ! empty($search) || ! empty($date_from) || ! empty($date_to) || ! empty($supplier_filter) || ! empty($status_filter);
    $supplierFilter = (string) ($supplier_filter ?? '');
    $statusFilter   = (string) ($status_filter ?? '');
?>

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/stock-in') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari no. transaksi, supplier, catatan..."
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari transaksi barang masuk"
                >
            </div>

            <input
                type="date"
                name="date_from"
                class="form-control gk-input"
                style="max-width: 165px;"
                value="<?= esc($date_from ?? '') ?>"
                aria-label="Dari tanggal"
                title="Dari tanggal"
            >

            <input
                type="date"
                name="date_to"
                class="form-control gk-input"
                style="max-width: 165px;"
                value="<?= esc($date_to ?? '') ?>"
                aria-label="Sampai tanggal"
                title="Sampai tanggal"
            >

            <select name="supplier_id" class="gk-filter-select" style="min-height: 44px; max-width: 210px;" aria-label="Filter supplier">
                <option value="">Semua Supplier</option>
                <?php foreach ($suppliers as $sup): ?>
                    <option value="<?= (int) $sup['id'] ?>" <?= ($supplierFilter === (string) $sup['id']) ? 'selected' : '' ?>>
                        <?= esc($sup['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="gk-filter-select" style="min-height: 44px;" aria-label="Filter status transaksi">
                <option value="">Semua Status</option>
                <option value="posted" <?= ($statusFilter === 'posted') ? 'selected' : '' ?>>Posted</option>
                <option value="reversed" <?= ($statusFilter === 'reversed') ? 'selected' : '' ?>>Reversed</option>
            </select>

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-funnel" aria-hidden="true"></i>
                <span>Filter</span>
            </button>

            <?php if ($hasFilter): ?>
                <a href="<?= site_url('/stock-in') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>

        <a href="<?= site_url('/stock-in/new') ?>" class="gk-btn gk-btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Catat Barang Masuk</span>
        </a>
    </div>

    <?php if (! empty($transactions)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">No. Transaksi</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Supplier</th>
                        <th scope="col" class="text-end">Total Item / Qty</th>
                        <th scope="col" class="text-end">Nilai Pembelian</th>
                        <th scope="col">Petugas</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end" style="width: 90px;">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $row): ?>
                        <?php $isPosted = ($row['status'] ?? '') === 'posted'; ?>
                        <tr>
                            <td>
                                <a href="<?= site_url('/stock-in/show/' . $row['id']) ?>" class="text-decoration-none">
                                    <span class="gk-code-pill"><?= esc($row['transaction_number']) ?></span>
                                </a>
                            </td>
                            <td class="tabular-nums text-nowrap">
                                <?= date('d/m/Y', strtotime((string) $row['transaction_date'])) ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= esc($row['supplier_name'] ?? '-') ?></div>
                                <?php if (! empty($row['notes'])): ?>
                                    <div class="text-muted small text-truncate" style="max-width: 240px;">
                                        <?= esc($row['notes']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end tabular-nums text-nowrap">
                                <span class="fw-semibold"><?= number_format((int) $row['total_qty'], 0, ',', '.') ?></span>
                                <span class="text-muted small">(<?= (int) $row['item_count'] ?> item)</span>
                            </td>
                            <td class="text-end tabular-nums fw-medium text-nowrap">
                                <?= gk_format_rupiah($row['total_value'] ?? 0) ?>
                            </td>
                            <td class="text-secondary small">
                                <?= esc($row['user_name'] ?? '-') ?>
                            </td>
                            <td>
                                <?php if ($isPosted): ?>
                                    <span class="gk-pill gk-pill-success">
                                        <span class="gk-pill-dot" aria-hidden="true"></span>
                                        Posted
                                    </span>
                                <?php else: ?>
                                    <span class="gk-pill gk-pill-danger">
                                        <span class="gk-pill-dot" aria-hidden="true"></span>
                                        Reversed
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a
                                    href="<?= site_url('/stock-in/show/' . $row['id']) ?>"
                                    class="gk-btn-icon"
                                    title="Detail transaksi <?= esc($row['transaction_number']) ?>"
                                    aria-label="Detail transaksi <?= esc($row['transaction_number']) ?>"
                                >
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= view('layouts/partials/pagination_footer', [
            'pager'        => $pager,
            'currentCount' => count($transactions),
            'entityLabel'  => 'transaksi masuk',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-box-arrow-in-down',
            'emptyTitle'       => $hasFilter ? 'Transaksi masuk tidak ditemukan' : 'Belum ada transaksi barang masuk',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada transaksi yang cocok dengan filter tanggal, supplier, atau kata kunci.'
                : 'Catat penerimaan barang dari supplier untuk menambah stok gudang secara otomatis.',
            'emptyActionUrl'   => $hasFilter ? site_url('/stock-in') : site_url('/stock-in/new'),
            'emptyActionLabel' => $hasFilter ? 'Reset Filter' : 'Catat Barang Masuk',
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-plus-lg',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

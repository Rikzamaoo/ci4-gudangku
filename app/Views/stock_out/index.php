<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $hasFilter    = ! empty($search) || ! empty($date_from) || ! empty($date_to) || ! empty($destination_filter) || ! empty($status_filter);
    $statusFilter = (string) ($status_filter ?? '');
?>

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/stock-out') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari no. transaksi, tujuan, catatan..."
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari transaksi barang keluar"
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

            <input
                type="text"
                name="destination"
                class="form-control gk-input"
                style="max-width: 200px;"
                placeholder="Filter tujuan/departemen..."
                value="<?= esc($destination_filter ?? '') ?>"
                aria-label="Filter tujuan pengeluaran"
            >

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
                <a href="<?= site_url('/stock-out') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>

        <a href="<?= site_url('/stock-out/new') ?>" class="gk-btn gk-btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Catat Barang Keluar</span>
        </a>
    </div>

    <?php if (! empty($transactions)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">No. Transaksi</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Penerima / Tujuan</th>
                        <th scope="col" class="text-end">Total Item / Qty</th>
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
                                <a href="<?= site_url('/stock-out/show/' . $row['id']) ?>" class="text-decoration-none">
                                    <span class="gk-code-pill"><?= esc($row['transaction_number']) ?></span>
                                </a>
                            </td>
                            <td class="tabular-nums text-nowrap">
                                <?= date('d/m/Y', strtotime((string) $row['transaction_date'])) ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= esc($row['destination']) ?></div>
                                <?php if (! empty($row['notes'])): ?>
                                    <div class="text-muted small text-truncate" style="max-width: 260px;">
                                        <?= esc($row['notes']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end tabular-nums text-nowrap">
                                <span class="fw-semibold"><?= number_format((int) $row['total_qty'], 0, ',', '.') ?></span>
                                <span class="text-muted small">(<?= (int) $row['item_count'] ?> item)</span>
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
                                    href="<?= site_url('/stock-out/show/' . $row['id']) ?>"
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
            'entityLabel'  => 'transaksi keluar',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-box-arrow-up',
            'emptyTitle'       => $hasFilter ? 'Transaksi keluar tidak ditemukan' : 'Belum ada transaksi barang keluar',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada transaksi yang cocok dengan filter tanggal, tujuan, atau kata kunci.'
                : 'Catat pengeluaran barang ke departemen atau penerima untuk mengurangi stok secara otomatis.',
            'emptyActionUrl'   => $hasFilter ? site_url('/stock-out') : site_url('/stock-out/new'),
            'emptyActionLabel' => $hasFilter ? 'Reset Filter' : 'Catat Barang Keluar',
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-plus-lg',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

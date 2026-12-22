<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $stock    = (int) $product['stock'];
    $stockMin = (int) $product['stock_minimum'];
    $unitCode = $product['unit_code'] ?? $product['unit_name'] ?? '';
    if ($stock <= 0) {
        $stockPill = 'gk-pill-danger';
        $stockLbl  = 'Out of Stock';
    } elseif ($stock <= $stockMin) {
        $stockPill = 'gk-pill-warning';
        $stockLbl  = 'Low Stock';
    } else {
        $stockPill = 'gk-pill-success';
        $stockLbl  = 'Normal';
    }
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/products') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Data Produk</span>
    </a>
    <?php if (is_admin()): ?>
        <a href="<?= site_url('/products/edit/' . $product['id']) ?>" class="gk-btn gk-btn-primary gk-btn-sm">
            <i class="bi bi-pencil" aria-hidden="true"></i>
            <span>Edit Produk</span>
        </a>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="gk-card h-100">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <span class="gk-code-pill mb-2"><?= esc($product['code']) ?></span>
                    <h2 class="h5 fw-semibold mb-1"><?= esc($product['name']) ?></h2>
                    <div class="small text-secondary"><?= esc($product['category_name'] ?? '-') ?></div>
                </div>
                <span class="gk-pill <?= ! empty($product['is_active']) ? 'gk-pill-success' : 'gk-pill-neutral' ?>">
                    <span class="gk-pill-dot" aria-hidden="true"></span>
                    <?= ! empty($product['is_active']) ? 'Aktif' : 'Nonaktif' ?>
                </span>
            </div>

            <div class="p-3 rounded-3 mb-3" style="background: var(--gk-surface-subtle);">
                <div class="small text-secondary mb-1">Stok Aktual</div>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <span class="gk-kpi-value" style="font-size: 1.85rem;"><?= number_format($stock, 0, ',', '.') ?></span>
                        <span class="text-secondary small ms-1"><?= esc($unitCode) ?></span>
                    </div>
                    <span class="gk-pill <?= $stockPill ?>">
                        <span class="gk-pill-dot" aria-hidden="true"></span>
                        <?= $stockLbl ?>
                    </span>
                </div>
            </div>

            <div class="row g-3 small">
                <div class="col-6">
                    <div class="text-muted mb-1">Batas Minimum</div>
                    <div class="fw-semibold tabular-nums"><?= number_format($stockMin, 0, ',', '.') ?> <?= esc($unitCode) ?></div>
                </div>
                <div class="col-6">
                    <div class="text-muted mb-1">Harga Beli Referensi</div>
                    <div class="fw-semibold tabular-nums"><?= gk_format_rupiah($product['purchase_price'] ?? 0) ?></div>
                </div>
                <div class="col-12">
                    <div class="text-muted mb-1">Deskripsi</div>
                    <div class="text-dark"><?= ! empty($product['description']) ? esc($product['description']) : '<span class="text-muted">&mdash;</span>' ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="gk-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="h6 fw-semibold mb-1">Riwayat Pergerakan Stok Terakhir</h3>
                    <p class="small text-secondary mb-0">10 mutasi stok terbaru untuk barang ini</p>
                </div>
                <a href="<?= site_url('/stock/history?product_id=' . $product['id']) ?>" class="gk-btn gk-btn-subtle gk-btn-sm">
                    Lihat Semua
                </a>
            </div>

            <?php if (! empty($movements)): ?>
                <div class="table-responsive">
                    <table class="table gk-table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Waktu</th>
                                <th scope="col">Jenis</th>
                                <th scope="col" class="text-end">Qty</th>
                                <th scope="col" class="text-end">Saldo Akhir</th>
                                <th scope="col">Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($movements as $mv): ?>
                                <?php
                                    $mType  = (string) $mv['movement_type'];
                                    $isPlus = in_array($mType, ['in', 'reversal_out', 'opening', 'adjustment_in'], true);
                                    $label  = $movement_labels[$mType] ?? $mType;
                                ?>
                                <tr>
                                    <td class="tabular-nums small text-nowrap"><?= date('d/m/Y H:i', strtotime((string) $mv['created_at'])) ?></td>
                                    <td><span class="gk-pill <?= $isPlus ? 'gk-pill-success' : 'gk-pill-warning' ?>"><?= esc($label) ?></span></td>
                                    <td class="text-end tabular-nums fw-semibold" style="color: <?= $isPlus ? 'var(--gk-success)' : 'var(--gk-danger)' ?>;">
                                        <?= $isPlus ? '+' : '-' ?><?= number_format((int) $mv['quantity'], 0, ',', '.') ?>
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
                    'emptyTitle' => 'Belum ada riwayat pergerakan',
                    'emptyDesc'  => 'Transaksi barang masuk, keluar, atau adjustment untuk produk ini akan muncul di sini.',
                ], ['saveData' => false]) ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

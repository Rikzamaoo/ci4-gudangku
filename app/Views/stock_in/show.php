<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isPosted   = ($tx['status'] ?? '') === 'posted';
    $totalQty   = 0;
    $grandTotal = 0.0;
    foreach ($items as $it) {
        $totalQty   += (int) $it['quantity'];
        $grandTotal += ((int) $it['quantity']) * ((float) $it['purchase_price']);
    }
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 d-print-none">
    <a href="<?= site_url('/stock-in') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Daftar Barang Masuk</span>
    </a>
    <div class="d-flex gap-2">
        <button type="button" class="gk-btn gk-btn-subtle gk-btn-sm" onclick="window.print()">
            <i class="bi bi-printer" aria-hidden="true"></i>
            <span>Cetak Bukti</span>
        </button>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <div class="gk-card mb-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--gk-border-subtle) !important;">
                <div>
                    <div class="text-muted small mb-1">Nomor Transaksi</div>
                    <h2 class="h4 fw-semibold font-mono-code mb-0"><?= esc($tx['transaction_number']) ?></h2>
                </div>
                <div>
                    <?php if ($isPosted): ?>
                        <span class="gk-pill gk-pill-success">
                            <span class="gk-pill-dot" aria-hidden="true"></span>
                            Posted
                        </span>
                    <?php else: ?>
                        <span class="gk-pill gk-pill-danger">
                            <span class="gk-pill-dot" aria-hidden="true"></span>
                            Reversed (Dibatalkan)
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-3 small mb-4">
                <div class="col-6 col-md-4">
                    <div class="text-muted mb-1">Tanggal Transaksi</div>
                    <div class="fw-semibold tabular-nums"><?= date('d/m/Y', strtotime((string) $tx['transaction_date'])) ?></div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="text-muted mb-1">Supplier</div>
                    <div class="fw-semibold"><?= esc($tx['supplier_name'] ?? '-') ?></div>
                    <?php if (! empty($tx['supplier_code'])): ?>
                        <div class="text-muted font-mono-code"><?= esc($tx['supplier_code']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-12 col-md-4">
                    <div class="text-muted mb-1">Dicatat Oleh</div>
                    <div class="fw-semibold"><?= esc($tx['user_name'] ?? '-') ?></div>
                    <div class="text-muted tabular-nums"><?= ! empty($tx['created_at']) ? date('d/m/Y H:i', strtotime((string) $tx['created_at'])) : '' ?></div>
                </div>
                <?php if (! empty($tx['notes'])): ?>
                    <div class="col-12">
                        <div class="text-muted mb-1">Catatan</div>
                        <div class="fw-medium"><?= esc($tx['notes']) ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table gk-table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">SKU</th>
                            <th scope="col">Nama Barang</th>
                            <th scope="col" class="text-end">Qty Masuk</th>
                            <th scope="col" class="text-end">Harga Beli</th>
                            <th scope="col" class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <?php $sub = ((int) $item['quantity']) * ((float) $item['purchase_price']); ?>
                            <tr>
                                <td><span class="gk-code-pill"><?= esc($item['product_code']) ?></span></td>
                                <td class="fw-semibold"><?= esc($item['product_name']) ?></td>
                                <td class="text-end tabular-nums text-nowrap">
                                    <strong>+<?= number_format((int) $item['quantity'], 0, ',', '.') ?></strong>
                                    <span class="text-muted small"><?= esc($item['unit_code'] ?? '') ?></span>
                                </td>
                                <td class="text-end tabular-nums text-nowrap"><?= gk_format_rupiah($item['purchase_price']) ?></td>
                                <td class="text-end tabular-nums fw-semibold text-nowrap"><?= gk_format_rupiah($sub) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end gap-4 mt-3 pt-3 border-top small" style="border-color: var(--gk-border-subtle) !important;">
                <div>
                    <span class="text-muted">Total Qty:</span>
                    <strong class="tabular-nums ms-1"><?= number_format($totalQty, 0, ',', '.') ?> unit</strong>
                </div>
                <div>
                    <span class="text-muted">Total Pembelian:</span>
                    <strong class="tabular-nums ms-1" style="color: var(--gk-primary);"><?= gk_format_rupiah($grandTotal) ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <?php if (! $isPosted && ! empty($reversal)): ?>
            <div class="gk-card">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="gk-kpi-icon" style="background: var(--gk-danger-bg); color: var(--gk-danger);">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="h6 fw-semibold mb-0">Histori Reversal</h3>
                        <p class="small text-secondary mb-0">Transaksi ini telah dibatalkan</p>
                    </div>
                </div>
                <div class="small d-flex flex-column gap-2">
                    <div>
                        <div class="text-muted">Dibatalkan Oleh</div>
                        <div class="fw-semibold"><?= esc($reversal['user_name'] ?? '-') ?></div>
                    </div>
                    <div>
                        <div class="text-muted">Waktu Pembatalan</div>
                        <div class="fw-semibold tabular-nums"><?= date('d/m/Y H:i', strtotime((string) $reversal['created_at'])) ?></div>
                    </div>
                    <div>
                        <div class="text-muted">Alasan Reversal</div>
                        <div class="p-2 rounded-3 mt-1" style="background: var(--gk-surface-subtle);">
                            <?= esc($reversal['reason']) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif ($isPosted): ?>
            <div class="gk-card">
                <h3 class="h6 fw-semibold mb-1">Koreksi &amp; Pembatalan</h3>
                <p class="small text-secondary mb-3">
                    Transaksi yang sudah diposting tidak dapat diedit atau dihapus langsung. Gunakan prosedur reversal untuk mengembalikan stok dan mencatat audit.
                </p>

                <?php if (is_admin()): ?>
                    <?= $this->include('layouts/partials/form_errors') ?>
                    <form
                        method="post"
                        action="<?= site_url('/stock-in/reverse/' . $tx['id']) ?>"
                        data-gk-confirm
                        data-gk-confirm-title="Konfirmasi Reversal Barang Masuk"
                        data-gk-confirm-message="Pembatalan akan mengurangi kembali stok barang yang masuk dari transaksi <?= esc($tx['transaction_number']) ?>. Lanjutkan?"
                        data-gk-confirm-btn="Ya, Batalkan Transaksi"
                    >
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="reverseReason" class="gk-label">Alasan Reversal <span class="text-danger">*</span></label>
                            <textarea
                                id="reverseReason"
                                name="reason"
                                class="form-control gk-textarea <?= gk_invalid_class('reason') ?>"
                                rows="3"
                                placeholder="Jelaskan alasan pembatalan transaksi"
                                required
                            ><?= esc(old('reason', '')) ?></textarea>
                            <?php if ($err = gk_field_error('reason')): ?>
                                <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="gk-btn gk-btn-danger-soft w-100">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                            <span>Batalkan (Reversal)</span>
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert gk-alert gk-alert-info small mb-0">
                        Hanya Administrator yang dapat melakukan reversal transaksi.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

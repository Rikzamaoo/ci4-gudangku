<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/stock-in') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Barang Masuk</span>
    </a>
</div>

<?= $this->include('layouts/partials/form_errors') ?>

<?php if (empty($suppliers) || empty($products)): ?>
    <div class="gk-card">
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => 'bi-exclamation-circle',
            'emptyTitle'       => 'Master data belum lengkap',
            'emptyDesc'        => 'Pastikan minimal ada satu Supplier aktif dan satu Produk aktif sebelum mencatat transaksi barang masuk.',
            'emptyActionUrl'   => empty($suppliers) ? site_url('/suppliers') : site_url('/products'),
            'emptyActionLabel' => empty($suppliers) ? 'Kelola Supplier' : 'Kelola Produk',
            'emptyActionIcon'  => 'bi-arrow-right',
        ], ['saveData' => false]) ?>
    </div>
<?php else: ?>
    <?php
        $oldProductIds = old('product_id');
        $oldQuantities = old('quantity');
        $oldPrices     = old('purchase_price');
        $rowCount      = is_array($oldProductIds) ? max(1, count($oldProductIds)) : 1;
    ?>

    <form method="post" action="<?= site_url('/stock-in/create') ?>" id="gkStockInForm" data-gk-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="submission_token" value="<?= esc($submission_token) ?>">

        <!-- Bagian 1: Header Transaksi -->
        <div class="gk-card mb-3">
            <div class="gk-form-section-title">Informasi Transaksi</div>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label for="txNumberPreview" class="gk-label">Nomor Transaksi (Otomatis)</label>
                    <input
                        type="text"
                        id="txNumberPreview"
                        class="form-control gk-input font-mono-code bg-light"
                        value="<?= esc($suggested_number) ?>"
                        readonly
                    >
                    <span class="gk-form-hint">Nomor final dihasilkan otomatis saat transaksi diposting.</span>
                </div>

                <div class="col-12 col-md-4">
                    <label for="txDate" class="gk-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        id="txDate"
                        name="transaction_date"
                        class="form-control gk-input <?= gk_invalid_class('transaction_date') ?>"
                        value="<?= esc(old('transaction_date', date('Y-m-d'))) ?>"
                        required
                    >
                    <?php if ($err = gk_field_error('transaction_date')): ?>
                        <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-md-4">
                    <label for="txSupplier" class="gk-label">Supplier <span class="text-danger">*</span></label>
                    <select
                        id="txSupplier"
                        name="supplier_id"
                        class="form-select gk-select <?= gk_invalid_class('supplier_id') ?>"
                        required
                    >
                        <option value="">Pilih Supplier...</option>
                        <?php foreach ($suppliers as $sup): ?>
                            <option value="<?= (int) $sup['id'] ?>" <?= ((string) old('supplier_id', '') === (string) $sup['id']) ? 'selected' : '' ?>>
                                <?= esc($sup['code']) ?> — <?= esc($sup['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($err = gk_field_error('supplier_id')): ?>
                        <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label for="txNotes" class="gk-label">Catatan Transaksi</label>
                    <textarea
                        id="txNotes"
                        name="notes"
                        class="form-control gk-textarea"
                        rows="2"
                        placeholder="Nomor surat jalan, kondisi penerimaan barang, atau catatan gudang (opsional)"
                    ><?= esc(old('notes', '')) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Bagian 2: Daftar Item Barang Masuk -->
        <div class="gk-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-semibold mb-1">Daftar Barang Masuk</h2>
                    <p class="small text-secondary mb-0">Tambahkan satu atau beberapa barang dengan kuantitas bulat &gt; 0.</p>
                </div>
                <button type="button" class="gk-btn gk-btn-subtle gk-btn-sm" id="gkAddStockInRow">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Baris Barang</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table gk-table align-middle" id="gkStockInTable">
                    <thead>
                        <tr>
                            <th scope="col" style="min-width: 260px;">Barang <span class="text-danger">*</span></th>
                            <th scope="col" style="width: 110px;">Satuan</th>
                            <th scope="col" style="width: 140px;">Kuantitas <span class="text-danger">*</span></th>
                            <th scope="col" style="width: 180px;">Harga Beli (Rp)</th>
                            <th scope="col" class="text-end" style="width: 160px;">Subtotal</th>
                            <th scope="col" class="text-end" style="width: 64px;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="gkStockInRows">
                        <?php for ($i = 0; $i < $rowCount; $i++): ?>
                            <?php
                                $selPid   = is_array($oldProductIds) ? (string) ($oldProductIds[$i] ?? '') : '';
                                $selQty   = is_array($oldQuantities) ? (string) ($oldQuantities[$i] ?? '1') : '1';
                                $selPrice = is_array($oldPrices) ? (string) ($oldPrices[$i] ?? '0') : '0';
                            ?>
                            <tr class="gk-item-row">
                                <td>
                                    <select name="product_id[]" class="form-select gk-select gk-product-select" required aria-label="Pilih barang">
                                        <option value="">Pilih Barang...</option>
                                        <?php foreach ($products as $p): ?>
                                            <option
                                                value="<?= (int) $p['id'] ?>"
                                                data-unit="<?= esc($p['unit_code'] ?? $p['unit_name'] ?? '-') ?>"
                                                data-price="<?= (float) $p['purchase_price'] ?>"
                                                data-stock="<?= (int) $p['stock'] ?>"
                                                <?= ($selPid === (string) $p['id']) ? 'selected' : '' ?>
                                            >
                                                <?= esc($p['code']) ?> — <?= esc($p['name']) ?> (Stok: <?= (int) $p['stock'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <span class="gk-pill gk-pill-neutral gk-unit-badge">-</span>
                                </td>
                                <td>
                                    <input
                                        type="number"
                                        name="quantity[]"
                                        class="form-control gk-input tabular-nums gk-qty-input"
                                        min="1"
                                        step="1"
                                        value="<?= esc($selQty) ?>"
                                        required
                                        aria-label="Kuantitas masuk"
                                    >
                                </td>
                                <td>
                                    <input
                                        type="number"
                                        name="purchase_price[]"
                                        class="form-control gk-input tabular-nums gk-price-input"
                                        min="0"
                                        step="1"
                                        value="<?= esc($selPrice) ?>"
                                        aria-label="Harga beli satuan"
                                    >
                                </td>
                                <td class="text-end tabular-nums fw-semibold gk-row-subtotal text-nowrap">
                                    Rp 0
                                </td>
                                <td class="text-end">
                                    <button type="button" class="gk-btn-icon is-danger gk-remove-row" title="Hapus baris" aria-label="Hapus baris">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3 pt-3 border-top" style="border-color: var(--gk-border-subtle) !important;">
                <div class="d-flex flex-wrap gap-4 small">
                    <div>
                        <span class="text-muted">Total Qty Masuk:</span>
                        <strong class="tabular-nums ms-1" id="gkTotalQty">0</strong>
                    </div>
                    <div>
                        <span class="text-muted">Total Nilai Pembelian:</span>
                        <strong class="tabular-nums ms-1" style="color: var(--gk-primary);" id="gkGrandTotal">Rp 0</strong>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= site_url('/stock-in') ?>" class="gk-btn gk-btn-outline">Batal</a>
                    <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Memposting...">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i>
                        <span>Simpan &amp; Posting Transaksi</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
<?php endif; ?>

<?= $this->endSection() ?>

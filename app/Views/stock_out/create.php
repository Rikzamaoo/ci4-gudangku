<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/stock-out') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Barang Keluar</span>
    </a>
</div>

<?= $this->include('layouts/partials/form_errors') ?>

<?php if (empty($products)): ?>
    <div class="gk-card">
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => 'bi-exclamation-circle',
            'emptyTitle'       => 'Belum ada produk aktif',
            'emptyDesc'        => 'Tambahkan atau aktifkan produk terlebih dahulu sebelum mencatat transaksi barang keluar.',
            'emptyActionUrl'   => site_url('/products'),
            'emptyActionLabel' => 'Lihat Data Produk',
            'emptyActionIcon'  => 'bi-arrow-right',
        ], ['saveData' => false]) ?>
    </div>
<?php else: ?>
    <?php
        $oldProductIds = old('product_id');
        $oldQuantities = old('quantity');
        $rowCount      = is_array($oldProductIds) ? max(1, count($oldProductIds)) : 1;
    ?>

    <form method="post" action="<?= site_url('/stock-out/create') ?>" id="gkStockOutForm" data-gk-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="submission_token" value="<?= esc($submission_token) ?>">

        <!-- Bagian 1: Header Transaksi -->
        <div class="gk-card mb-3">
            <div class="gk-form-section-title">Informasi Pengeluaran</div>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label for="txOutNumberPreview" class="gk-label">Nomor Transaksi (Otomatis)</label>
                    <input
                        type="text"
                        id="txOutNumberPreview"
                        class="form-control gk-input font-mono-code bg-light"
                        value="<?= esc($suggested_number) ?>"
                        readonly
                    >
                    <span class="gk-form-hint">Nomor final dihasilkan otomatis saat transaksi diposting.</span>
                </div>

                <div class="col-12 col-md-4">
                    <label for="txOutDate" class="gk-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        id="txOutDate"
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
                    <label for="txDestination" class="gk-label">Penerima / Departemen / Tujuan <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="txDestination"
                        name="destination"
                        class="form-control gk-input <?= gk_invalid_class('destination') ?>"
                        value="<?= esc(old('destination', '')) ?>"
                        placeholder="cth: Divisi Operasional / Toko Cabang"
                        required
                    >
                    <?php if ($err = gk_field_error('destination')): ?>
                        <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label for="txOutNotes" class="gk-label">Catatan Pengeluaran</label>
                    <textarea
                        id="txOutNotes"
                        name="notes"
                        class="form-control gk-textarea"
                        rows="2"
                        placeholder="Nomor permintaan barang, keperluan proyek, atau keterangan tambahan (opsional)"
                    ><?= esc(old('notes', '')) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Bagian 2: Daftar Item Barang Keluar -->
        <div class="gk-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-1">Daftar Barang Keluar</h2>
                    <p class="small text-secondary mb-0">Sistem memvalidasi ketersediaan stok aktual dan menolak pengeluaran melebihi stok.</p>
                </div>
                <button type="button" class="gk-btn gk-btn-subtle gk-btn-sm" id="gkAddStockOutRow">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Baris Barang</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table gk-table align-middle" id="gkStockOutTable">
                    <thead>
                        <tr>
                            <th scope="col" style="min-width: 280px;">Barang <span class="text-danger">*</span></th>
                            <th scope="col" class="text-end" style="width: 150px;">Stok Tersedia</th>
                            <th scope="col" style="width: 160px;">Kuantitas Keluar <span class="text-danger">*</span></th>
                            <th scope="col" style="width: 160px;">Validasi Stok</th>
                            <th scope="col" class="text-end" style="width: 64px;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="gkStockOutRows">
                        <?php for ($i = 0; $i < $rowCount; $i++): ?>
                            <?php
                                $selPid = is_array($oldProductIds) ? (string) ($oldProductIds[$i] ?? '') : '';
                                $selQty = is_array($oldQuantities) ? (string) ($oldQuantities[$i] ?? '1') : '1';
                            ?>
                            <tr class="gk-out-row">
                                <td>
                                    <select name="product_id[]" class="form-select gk-select gk-out-product" required aria-label="Pilih barang">
                                        <option value="">Pilih Barang...</option>
                                        <?php foreach ($products as $p): ?>
                                            <option
                                                value="<?= (int) $p['id'] ?>"
                                                data-unit="<?= esc($p['unit_code'] ?? $p['unit_name'] ?? '-') ?>"
                                                data-stock="<?= (int) $p['stock'] ?>"
                                                <?= ($selPid === (string) $p['id']) ? 'selected' : '' ?>
                                            >
                                                <?= esc($p['code']) ?> — <?= esc($p['name']) ?> (Stok: <?= (int) $p['stock'] ?> <?= esc($p['unit_code'] ?? '') ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td class="text-end tabular-nums text-nowrap">
                                    <span class="fw-bold gk-available-stock">-</span>
                                    <span class="text-muted small gk-out-unit"></span>
                                </td>
                                <td>
                                    <input
                                        type="number"
                                        name="quantity[]"
                                        class="form-control gk-input tabular-nums gk-out-qty"
                                        min="1"
                                        step="1"
                                        value="<?= esc($selQty) ?>"
                                        required
                                        aria-label="Kuantitas keluar"
                                    >
                                </td>
                                <td>
                                    <span class="gk-pill gk-pill-neutral gk-stock-check">Pilih barang</span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="gk-btn-icon is-danger gk-remove-out-row" title="Hapus baris" aria-label="Hapus baris">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3 pt-3 border-top" style="border-color: var(--gk-border-subtle) !important;">
                <div class="small">
                    <span class="text-muted">Total Qty Keluar:</span>
                    <strong class="tabular-nums ms-1" id="gkOutTotalQty">0</strong> unit
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= site_url('/stock-out') ?>" class="gk-btn gk-btn-outline">Batal</a>
                    <button type="submit" class="gk-btn gk-btn-primary" id="gkSubmitStockOut" data-loading-text="Memvalidasi &amp; Memposting...">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i>
                        <span>Simpan &amp; Posting Transaksi</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('gkStockOutRows');
    const addBtn = document.getElementById('gkAddStockOutRow');
    const totalQtyEl = document.getElementById('gkOutTotalQty');
    if (!tbody || !addBtn) return;

    const templateRow = tbody.querySelector('.gk-out-row')?.cloneNode(true);

    const recalc = () => {
        const rows = tbody.querySelectorAll('.gk-out-row');
        const requestedByProduct = {};
        let totalQty = 0;

        rows.forEach((row) => {
            const select = row.querySelector('.gk-out-product');
            const qtyInput = row.querySelector('.gk-out-qty');
            const pid = select?.value || '';
            const qty = Math.max(0, parseInt(qtyInput?.value || '0', 10) || 0);
            totalQty += qty;
            if (pid) {
                requestedByProduct[pid] = (requestedByProduct[pid] || 0) + qty;
            }
        });

        rows.forEach((row) => {
            const select = row.querySelector('.gk-out-product');
            const stockEl = row.querySelector('.gk-available-stock');
            const unitEl = row.querySelector('.gk-out-unit');
            const qtyInput = row.querySelector('.gk-out-qty');
            const checkEl = row.querySelector('.gk-stock-check');
            const rmBtn = row.querySelector('.gk-remove-out-row');

            const opt = select?.selectedOptions?.[0];
            const pid = select?.value || '';
            const qty = Math.max(0, parseInt(qtyInput?.value || '0', 10) || 0);

            if (opt && pid) {
                const avail = parseInt(opt.dataset.stock || '0', 10) || 0;
                const unit = opt.dataset.unit || '';
                const totalNeeded = requestedByProduct[pid] || qty;

                if (stockEl) stockEl.textContent = avail.toLocaleString('id-ID');
                if (unitEl) unitEl.textContent = unit;

                if (avail <= 0) {
                    checkEl.className = 'gk-pill gk-pill-danger gk-stock-check';
                    checkEl.textContent = 'Stok Habis';
                } else if (qty <= 0) {
                    checkEl.className = 'gk-pill gk-pill-warning gk-stock-check';
                    checkEl.textContent = 'Qty > 0';
                } else if (totalNeeded > avail) {
                    checkEl.className = 'gk-pill gk-pill-danger gk-stock-check';
                    checkEl.textContent = `Melebihi stok (${avail})`;
                } else {
                    checkEl.className = 'gk-pill gk-pill-success gk-stock-check';
                    checkEl.textContent = 'Stok Cukup';
                }
            } else {
                if (stockEl) stockEl.textContent = '-';
                if (unitEl) unitEl.textContent = '';
                checkEl.className = 'gk-pill gk-pill-neutral gk-stock-check';
                checkEl.textContent = 'Pilih barang';
            }

            if (rmBtn) rmBtn.disabled = rows.length <= 1;
        });

        if (totalQtyEl) totalQtyEl.textContent = totalQty.toLocaleString('id-ID');
    };

    const bindRow = (row) => {
        row.querySelector('.gk-out-product')?.addEventListener('change', recalc);
        row.querySelector('.gk-out-qty')?.addEventListener('input', recalc);
        row.querySelector('.gk-remove-out-row')?.addEventListener('click', () => {
            if (tbody.querySelectorAll('.gk-out-row').length > 1) {
                row.remove();
                recalc();
            }
        });
    };

    tbody.querySelectorAll('.gk-out-row').forEach(bindRow);
    recalc();

    addBtn.addEventListener('click', () => {
        if (!templateRow) return;
        const clone = templateRow.cloneNode(true);
        clone.querySelector('.gk-out-product').value = '';
        clone.querySelector('.gk-out-qty').value = '1';
        tbody.appendChild(clone);
        bindRow(clone);
        recalc();
        clone.querySelector('.gk-out-product')?.focus();
    });
});
</script>
<?= $this->endSection() ?>

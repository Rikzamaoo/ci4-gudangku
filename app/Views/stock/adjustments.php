<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $hasFilter = ! empty($search) || ! empty($date_from) || ! empty($date_to); ?>

<!-- Tab Navigasi Modul Stok -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/stock') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-activity" aria-hidden="true"></i>
        <span>Monitoring Stok</span>
    </a>
    <a href="<?= site_url('/stock/history') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-clock-history" aria-hidden="true"></i>
        <span>Riwayat Pergerakan</span>
    </a>
    <a href="<?= site_url('/stock/adjustments') ?>" class="gk-btn gk-btn-primary gk-btn-sm">
        <i class="bi bi-sliders" aria-hidden="true"></i>
        <span>Penyesuaian Stok</span>
    </a>
</div>

<div class="row g-3">
    <!-- Form Prosedur Adjustment (Admin Only) -->
    <div class="col-12 col-lg-4">
        <div class="gk-card">
            <h2 class="h6 fw-bold mb-1">Buat Penyesuaian Stok</h2>
            <p class="small text-secondary mb-3">
                Gunakan form ini hanya untuk hasil stok opname fisik atau koreksi resmi yang tercatat audit.
            </p>

            <?= $this->include('layouts/partials/form_errors') ?>

            <form method="post" action="<?= site_url('/stock/adjustments/create') ?>" data-gk-submit>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="adjProduct" class="gk-label">Barang <span class="text-danger">*</span></label>
                    <select id="adjProduct" name="product_id" class="form-select gk-select <?= gk_invalid_class('product_id') ?>" required>
                        <option value="">Pilih Barang...</option>
                        <?php foreach ($products as $p): ?>
                            <option
                                value="<?= (int) $p['id'] ?>"
                                data-stock="<?= (int) $p['stock'] ?>"
                                data-unit="<?= esc($p['unit_code'] ?? '') ?>"
                                <?= ((string) old('product_id', '') === (string) $p['id']) ? 'selected' : '' ?>
                            >
                                <?= esc($p['code']) ?> — <?= esc($p['name']) ?> (Sistem: <?= (int) $p['stock'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($err = gk_field_error('product_id')): ?>
                        <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                    <?php endif; ?>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="adjSystemStock" class="gk-label">Stok Sistem</label>
                        <input type="text" id="adjSystemStock" class="form-control gk-input tabular-nums bg-light" value="-" readonly>
                    </div>
                    <div class="col-6">
                        <label for="adjActualStock" class="gk-label">Stok Fisik Aktual <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            id="adjActualStock"
                            name="actual_stock"
                            class="form-control gk-input tabular-nums <?= gk_invalid_class('actual_stock') ?>"
                            min="0"
                            step="1"
                            value="<?= esc(old('actual_stock', '0')) ?>"
                            required
                        >
                        <?php if ($err = gk_field_error('actual_stock')): ?>
                            <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="adjDate" class="gk-label">Tanggal Penyesuaian <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        id="adjDate"
                        name="adjustment_date"
                        class="form-control gk-input <?= gk_invalid_class('adjustment_date') ?>"
                        value="<?= esc(old('adjustment_date', date('Y-m-d'))) ?>"
                        required
                    >
                    <?php if ($err = gk_field_error('adjustment_date')): ?>
                        <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="adjReason" class="gk-label">Alasan / Berita Acara <span class="text-danger">*</span></label>
                    <textarea
                        id="adjReason"
                        name="reason"
                        class="form-control gk-textarea <?= gk_invalid_class('reason') ?>"
                        rows="3"
                        placeholder="cth: Hasil stok opname bulanan — selisih 2 unit rusak"
                        required
                    ><?= esc(old('reason', '')) ?></textarea>
                    <?php if ($err = gk_field_error('reason')): ?>
                        <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="gk-btn gk-btn-primary w-100" data-loading-text="Menyimpan...">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    <span>Simpan Penyesuaian Stok</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar Riwayat Penyesuaian -->
    <div class="col-12 col-lg-8">
        <div class="gk-card">
            <div class="gk-table-toolbar">
                <form method="get" action="<?= site_url('/stock/adjustments') ?>" class="gk-table-filters">
                    <div class="gk-input-icon">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input
                            type="text"
                            name="search"
                            class="form-control gk-input"
                            placeholder="Cari no. adjustment, barang, alasan..."
                            value="<?= esc($search ?? '') ?>"
                            aria-label="Cari riwayat penyesuaian stok"
                        >
                    </div>
                    <input type="date" name="date_from" class="form-control gk-input" style="max-width: 155px;" value="<?= esc($date_from ?? '') ?>" aria-label="Dari tanggal">
                    <input type="date" name="date_to" class="form-control gk-input" style="max-width: 155px;" value="<?= esc($date_to ?? '') ?>" aria-label="Sampai tanggal">
                    <button type="submit" class="gk-btn gk-btn-subtle">
                        <i class="bi bi-funnel" aria-hidden="true"></i>
                        <span>Filter</span>
                    </button>
                    <?php if ($hasFilter): ?>
                        <a href="<?= site_url('/stock/adjustments') ?>" class="gk-btn gk-btn-outline">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if (! empty($adjustments)): ?>
                <div class="table-responsive">
                    <table class="table gk-table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">No. Adjustment</th>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Barang</th>
                                <th scope="col" class="text-end">Sistem &rarr; Aktual</th>
                                <th scope="col" class="text-end">Selisih</th>
                                <th scope="col">Alasan &amp; Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($adjustments as $row): ?>
                                <?php $diff = (int) $row['difference']; ?>
                                <tr>
                                    <td><span class="gk-code-pill"><?= esc($row['adjustment_number']) ?></span></td>
                                    <td class="tabular-nums small text-nowrap"><?= date('d/m/Y', strtotime((string) $row['adjustment_date'])) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($row['product_name']) ?></div>
                                        <div class="text-muted font-mono-code small"><?= esc($row['product_code']) ?></div>
                                    </td>
                                    <td class="text-end tabular-nums text-nowrap">
                                        <?= (int) $row['system_stock'] ?> &rarr; <strong><?= (int) $row['actual_stock'] ?></strong>
                                        <span class="text-muted small"><?= esc($row['unit_code'] ?? '') ?></span>
                                    </td>
                                    <td class="text-end tabular-nums text-nowrap">
                                        <span class="gk-pill <?= $diff > 0 ? 'gk-pill-success' : 'gk-pill-danger' ?>">
                                            <?= $diff > 0 ? '+' . $diff : $diff ?>
                                        </span>
                                    </td>
                                    <td class="small">
                                        <div><?= esc($row['reason']) ?></div>
                                        <div class="text-muted"><?= esc($row['user_name'] ?? '-') ?></div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?= view('layouts/partials/pagination_footer', [
                    'pager'        => $pager,
                    'currentCount' => count($adjustments),
                    'entityLabel'  => 'penyesuaian stok',
                ]) ?>
            <?php else: ?>
                <?= view('layouts/partials/empty_state', [
                    'emptyIcon'  => 'bi-sliders',
                    'emptyTitle' => 'Belum ada penyesuaian stok',
                    'emptyDesc'  => 'Riwayat penyesuaian stok dari prosedur stok opname akan tampil di sini.',
                ], ['saveData' => false]) ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('adjProduct');
    const sysInput = document.getElementById('adjSystemStock');
    const actInput = document.getElementById('adjActualStock');
    if (!sel || !sysInput) return;

    const syncStock = () => {
        const opt = sel.selectedOptions?.[0];
        if (opt && opt.value) {
            sysInput.value = `${opt.dataset.stock || '0'} ${opt.dataset.unit || ''}`.trim();
            if (actInput && actInput.value === '0') {
                actInput.value = opt.dataset.stock || '0';
            }
        } else {
            sysInput.value = '-';
        }
    };

    sel.addEventListener('change', syncStock);
    syncStock();
});
</script>
<?= $this->endSection() ?>

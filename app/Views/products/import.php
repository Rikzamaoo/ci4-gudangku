<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $importErrors = session()->getFlashdata('import_errors') ?? []; ?>

<div class="gk-card" style="max-width: 720px;">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h2 class="h6 fw-semibold mb-1">Unggah File CSV Barang</h2>
            <p class="small text-secondary mb-0">
                Jika ada 1 baris tidak valid, seluruh import dibatalkan otomatis agar data tetap bersih.
                Stok awal setiap barang selalu diset <strong>0</strong>.
            </p>
        </div>
        <a href="<?= site_url('/products/import/template') ?>" class="gk-btn gk-btn-outline gk-btn-sm" data-no-pjax>
            <i class="bi bi-download" aria-hidden="true"></i>
            <span>Unduh Template CSV</span>
        </a>
    </div>

    <?php if (! empty($importErrors)): ?>
        <div class="alert alert-danger gk-alert gk-shake small mb-4" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i> Import dibatalkan karena kesalahan berikut:</div>
            <ul class="mb-0 ps-3">
                <?php foreach ($importErrors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('/products/import') ?>" enctype="multipart/form-data" data-gk-submit>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="csvFile" class="form-label small fw-semibold">File CSV <span class="text-danger">*</span></label>
            <input
                type="file"
                id="csvFile"
                name="csv_file"
                class="form-control gk-input"
                accept=".csv,text/csv"
                required
            >
            <div class="form-text small">Maksimal 2 MB dan 500 baris data. Kolom wajib: <code>code, name, category_code, unit_code</code>.</div>
        </div>

        <div class="small text-secondary bg-light rounded-3 p-3 mb-4">
            <div class="fw-semibold text-dark mb-1">Contoh format header:</div>
            <code class="d-block">code,name,category_code,unit_code,purchase_price,stock_minimum,description,is_active</code>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Mengimpor...">
                <i class="bi bi-upload" aria-hidden="true"></i>
                <span>Proses Import</span>
            </button>
            <a href="<?= site_url('/products') ?>" class="gk-btn gk-btn-subtle">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

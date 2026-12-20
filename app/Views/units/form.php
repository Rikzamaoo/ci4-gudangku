<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isEdit = isset($unit); ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/units') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Data Satuan</span>
    </a>
</div>

<div class="gk-card" style="max-width: 600px;">
    <?= $this->include('layouts/partials/form_errors') ?>

    <form
        method="post"
        action="<?= $isEdit ? site_url('/units/update/' . $unit['id']) : site_url('/units/create') ?>"
        data-gk-submit
    >
        <?= csrf_field() ?>

        <div class="gk-form-section-title">Detail Satuan</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-5">
                <label for="unitCode" class="gk-label">
                    Kode Satuan <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="unitCode"
                    name="code"
                    class="form-control gk-input font-mono-code <?= gk_invalid_class('code') ?>"
                    value="<?= esc(old('code', $unit['code'] ?? '')) ?>"
                    placeholder="cth: PCS"
                    required
                    autofocus
                >
                <?php if ($err = gk_field_error('code')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-sm-7">
                <label for="unitName" class="gk-label">
                    Nama Satuan <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="unitName"
                    name="name"
                    class="form-control gk-input <?= gk_invalid_class('name') ?>"
                    value="<?= esc(old('name', $unit['name'] ?? '')) ?>"
                    placeholder="cth: Pieces"
                    required
                >
                <?php if ($err = gk_field_error('name')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <div class="form-check form-switch gk-form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        id="is_active"
                        <?= ((string) old('is_active', $unit['is_active'] ?? 1) === '1') ? 'checked' : '' ?>
                    >
                    <label class="form-check-label fw-medium ms-1" for="is_active">
                        Status Aktif <span class="text-muted small fw-normal">(Dapat dipilih saat menambah produk)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="gk-form-actions">
            <a href="<?= site_url('/units') ?>" class="gk-btn gk-btn-outline">Batal</a>
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Satuan' ?></span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

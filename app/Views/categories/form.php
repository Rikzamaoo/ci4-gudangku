<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isEdit = isset($category); ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/categories') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Data Kategori</span>
    </a>
</div>

<div class="gk-card" style="max-width: 640px;">
    <?= $this->include('layouts/partials/form_errors') ?>

    <form
        method="post"
        action="<?= $isEdit ? site_url('/categories/update/' . $category['id']) : site_url('/categories/create') ?>"
        data-gk-submit
    >
        <?= csrf_field() ?>

        <div class="gk-form-section-title">Detail Kategori</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-5">
                <label for="categoryCode" class="gk-label">
                    Kode Kategori <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="categoryCode"
                    name="code"
                    class="form-control gk-input font-mono-code <?= gk_invalid_class('code') ?>"
                    value="<?= esc(old('code', $category['code'] ?? '')) ?>"
                    placeholder="cth: KAT-01"
                    required
                    autofocus
                >
                <?php if ($err = gk_field_error('code')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-sm-7">
                <label for="categoryName" class="gk-label">
                    Nama Kategori <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="categoryName"
                    name="name"
                    class="form-control gk-input <?= gk_invalid_class('name') ?>"
                    value="<?= esc(old('name', $category['name'] ?? '')) ?>"
                    placeholder="cth: Elektronik & Komponen"
                    required
                >
                <?php if ($err = gk_field_error('name')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label for="categoryDescription" class="gk-label">Deskripsi</label>
                <textarea
                    id="categoryDescription"
                    name="description"
                    class="form-control gk-textarea"
                    rows="3"
                    placeholder="Keterangan singkat cakupan kategori ini (opsional)"
                ><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
            </div>

            <div class="col-12">
                <div class="form-check form-switch gk-form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        id="is_active"
                        <?= ((string) old('is_active', $category['is_active'] ?? 1) === '1') ? 'checked' : '' ?>
                    >
                    <label class="form-check-label fw-medium ms-1" for="is_active">
                        Status Aktif <span class="text-muted small fw-normal">(Tersedia saat memilih kategori produk)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="gk-form-actions">
            <a href="<?= site_url('/categories') ?>" class="gk-btn gk-btn-outline">Batal</a>
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' ?></span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

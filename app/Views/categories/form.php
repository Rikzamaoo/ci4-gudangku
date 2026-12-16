<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $errs = session()->getFlashdata('errors') ?? []; ?>

<div class="gk-card" style="max-width: 620px;">
    <?php if (!empty($errs)): ?>
        <div class="alert alert-danger gk-alert gk-shake small mb-4" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian berikut:</div>
            <?php foreach ($errs as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= isset($category) ? site_url('/categories/update/' . $category['id']) : site_url('/categories/create') ?>" data-gk-submit>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="categoryCode" class="form-label small fw-semibold">Kode Kategori <span class="text-danger">*</span></label>
            <input
                type="text"
                id="categoryCode"
                name="code"
                class="form-control gk-input font-mono-code <?= isset($errs['code']) ? 'is-invalid' : '' ?>"
                value="<?= esc(old('code', $category['code'] ?? '')) ?>"
                required
            >
            <?php if (isset($errs['code'])): ?>
                <div class="invalid-feedback"><?= esc($errs['code']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="categoryName" class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
            <input
                type="text"
                id="categoryName"
                name="name"
                class="form-control gk-input <?= isset($errs['name']) ? 'is-invalid' : '' ?>"
                value="<?= esc(old('name', $category['name'] ?? '')) ?>"
                required
            >
            <?php if (isset($errs['name'])): ?>
                <div class="invalid-feedback"><?= esc($errs['name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="categoryDescription" class="form-label small fw-semibold">Deskripsi</label>
            <textarea id="categoryDescription" name="description" class="form-control gk-input" rows="3"><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
        </div>

        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= (old('is_active', $category['is_active'] ?? 1) == 1) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="is_active">Status Aktif</label>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check-lg"></i>
                <span>Simpan Kategori</span>
            </button>
            <a href="<?= site_url('/categories') ?>" class="gk-btn gk-btn-subtle">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

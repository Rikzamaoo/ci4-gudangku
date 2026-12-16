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

    <form method="post" action="<?= isset($unit) ? site_url('/units/update/' . $unit['id']) : site_url('/units/create') ?>" data-gk-submit>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="unitCode" class="form-label small fw-semibold">Kode Satuan <span class="text-danger">*</span></label>
            <input
                type="text"
                id="unitCode"
                name="code"
                class="form-control gk-input font-mono-code <?= isset($errs['code']) ? 'is-invalid' : '' ?>"
                value="<?= esc(old('code', $unit['code'] ?? '')) ?>"
                placeholder="Contoh: PCS"
                autocomplete="off"
                required
            >
            <?php if (isset($errs['code'])): ?>
                <div class="invalid-feedback"><?= esc($errs['code']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="unitName" class="form-label small fw-semibold">Nama Satuan <span class="text-danger">*</span></label>
            <input
                type="text"
                id="unitName"
                name="name"
                class="form-control gk-input <?= isset($errs['name']) ? 'is-invalid' : '' ?>"
                value="<?= esc(old('name', $unit['name'] ?? '')) ?>"
                placeholder="Contoh: Pieces"
                autocomplete="off"
                required
            >
            <?php if (isset($errs['name'])): ?>
                <div class="invalid-feedback"><?= esc($errs['name']) ?></div>
            <?php endif; ?>
        </div>

        <?php
            $isActiveChecked = !empty($errs)
                ? (old('is_active') === '1')
                : ((int) ($unit['is_active'] ?? 1) === 1);
        ?>
        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= $isActiveChecked ? 'checked' : '' ?>>
                <label class="form-check-label small" for="is_active">Status Aktif</label>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check-lg"></i>
                <span>Simpan Satuan</span>
            </button>
            <a href="<?= site_url('/units') ?>" class="gk-btn gk-btn-subtle">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

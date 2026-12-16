<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $errs = session()->getFlashdata('errors') ?? []; ?>

<div class="gk-card" style="max-width: 820px;">
    <?php if (!empty($errs)): ?>
        <div class="alert alert-danger gk-alert gk-shake small mb-4" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian berikut:</div>
            <?php foreach ($errs as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= isset($supplier) ? site_url('/suppliers/update/' . $supplier['id']) : site_url('/suppliers/create') ?>" data-gk-submit>
        <?= csrf_field() ?>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="supplierCode" class="form-label small fw-semibold">Kode Supplier <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="supplierCode"
                    name="code"
                    class="form-control gk-input font-mono-code <?= isset($errs['code']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('code', $supplier['code'] ?? '')) ?>"
                    required
                >
                <?php if (isset($errs['code'])): ?>
                    <div class="invalid-feedback"><?= esc($errs['code']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <label for="supplierName" class="form-label small fw-semibold">Nama Supplier <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="supplierName"
                    name="name"
                    class="form-control gk-input <?= isset($errs['name']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('name', $supplier['name'] ?? '')) ?>"
                    required
                >
                <?php if (isset($errs['name'])): ?>
                    <div class="invalid-feedback"><?= esc($errs['name']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="supplierContact" class="form-label small fw-semibold">Nama Kontak (PIC)</label>
                <input type="text" id="supplierContact" name="contact_name" class="form-control gk-input" value="<?= esc(old('contact_name', $supplier['contact_name'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
                <label for="supplierPhone" class="form-label small fw-semibold">Nomor Telepon</label>
                <input type="text" id="supplierPhone" name="phone" class="form-control gk-input tabular-nums" value="<?= esc(old('phone', $supplier['phone'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
                <label for="supplierEmail" class="form-label small fw-semibold">Email</label>
                <input type="email" id="supplierEmail" name="email" class="form-control gk-input" value="<?= esc(old('email', $supplier['email'] ?? '')) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="supplierAddress" class="form-label small fw-semibold">Alamat</label>
            <textarea id="supplierAddress" name="address" class="form-control gk-input" rows="2"><?= esc(old('address', $supplier['address'] ?? '')) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="supplierNotes" class="form-label small fw-semibold">Catatan Tambahan</label>
            <textarea id="supplierNotes" name="notes" class="form-control gk-input" rows="2"><?= esc(old('notes', $supplier['notes'] ?? '')) ?></textarea>
        </div>

        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= (old('is_active', $supplier['is_active'] ?? 1) == 1) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="is_active">Status Aktif</label>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check-lg"></i>
                <span>Simpan Supplier</span>
            </button>
            <a href="<?= site_url('/suppliers') ?>" class="gk-btn gk-btn-subtle">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

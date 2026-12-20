<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isEdit = isset($supplier); ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/suppliers') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Data Supplier</span>
    </a>
</div>

<div class="gk-card" style="max-width: 820px;">
    <?= $this->include('layouts/partials/form_errors') ?>

    <form
        method="post"
        action="<?= $isEdit ? site_url('/suppliers/update/' . $supplier['id']) : site_url('/suppliers/create') ?>"
        data-gk-submit
    >
        <?= csrf_field() ?>

        <div class="gk-form-section-title">Identitas Supplier</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <label for="supplierCode" class="gk-label">
                    Kode Supplier <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="supplierCode"
                    name="code"
                    class="form-control gk-input font-mono-code <?= gk_invalid_class('code') ?>"
                    value="<?= esc(old('code', $supplier['code'] ?? '')) ?>"
                    placeholder="cth: SUP-001"
                    required
                    autofocus
                >
                <?php if ($err = gk_field_error('code')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-8">
                <label for="supplierName" class="gk-label">
                    Nama Supplier <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="supplierName"
                    name="name"
                    class="form-control gk-input <?= gk_invalid_class('name') ?>"
                    value="<?= esc(old('name', $supplier['name'] ?? '')) ?>"
                    placeholder="Masukkan nama perusahaan atau vendor"
                    required
                >
                <?php if ($err = gk_field_error('name')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="gk-form-section-title">Kontak &amp; Alamat</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <label for="contactName" class="gk-label">Nama Kontak (PIC)</label>
                <input
                    type="text"
                    id="contactName"
                    name="contact_name"
                    class="form-control gk-input"
                    value="<?= esc(old('contact_name', $supplier['contact_name'] ?? '')) ?>"
                    placeholder="cth: Budi Santoso"
                >
            </div>
            <div class="col-12 col-md-4">
                <label for="supplierPhone" class="gk-label">Nomor Telepon</label>
                <input
                    type="text"
                    id="supplierPhone"
                    name="phone"
                    class="form-control gk-input tabular-nums"
                    value="<?= esc(old('phone', $supplier['phone'] ?? '')) ?>"
                    placeholder="cth: 0812-3456-7890"
                >
            </div>
            <div class="col-12 col-md-4">
                <label for="supplierEmail" class="gk-label">Email</label>
                <input
                    type="email"
                    id="supplierEmail"
                    name="email"
                    class="form-control gk-input"
                    value="<?= esc(old('email', $supplier['email'] ?? '')) ?>"
                    placeholder="sales@vendor.co.id"
                >
            </div>

            <div class="col-12">
                <label for="supplierAddress" class="gk-label">Alamat</label>
                <textarea
                    id="supplierAddress"
                    name="address"
                    class="form-control gk-textarea"
                    rows="2"
                    placeholder="Alamat lengkap gudang atau kantor supplier (opsional)"
                ><?= esc(old('address', $supplier['address'] ?? '')) ?></textarea>
            </div>

            <div class="col-12">
                <label for="supplierNotes" class="gk-label">Catatan Tambahan</label>
                <textarea
                    id="supplierNotes"
                    name="notes"
                    class="form-control gk-textarea"
                    rows="2"
                    placeholder="Jadwal pengiriman, termin pembayaran, atau catatan lain (opsional)"
                ><?= esc(old('notes', $supplier['notes'] ?? '')) ?></textarea>
            </div>

            <div class="col-12">
                <div class="form-check form-switch gk-form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        id="is_active"
                        <?= ((string) old('is_active', $supplier['is_active'] ?? 1) === '1') ? 'checked' : '' ?>
                    >
                    <label class="form-check-label fw-medium ms-1" for="is_active">
                        Status Aktif <span class="text-muted small fw-normal">(Dapat dipilih pada transaksi barang masuk)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="gk-form-actions">
            <a href="<?= site_url('/suppliers') ?>" class="gk-btn gk-btn-outline">Batal</a>
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Supplier' ?></span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

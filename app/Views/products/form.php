<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isEdit = isset($product); ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/products') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Data Produk</span>
    </a>
</div>

<div class="gk-card" style="max-width: 820px;">
    <?= $this->include('layouts/partials/form_errors') ?>

    <form
        method="post"
        action="<?= $isEdit ? site_url('/products/update/' . $product['id']) : site_url('/products/create') ?>"
        data-gk-submit
    >
        <?= csrf_field() ?>

        <div class="gk-form-section-title">Informasi Utama</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <label for="productCode" class="gk-label">
                    Kode Produk (SKU) <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="productCode"
                    name="code"
                    class="form-control gk-input font-mono-code <?= gk_invalid_class('code') ?>"
                    value="<?= esc(old('code', $product['code'] ?? '')) ?>"
                    placeholder="cth: BRG-001"
                    required
                    autofocus
                >
                <?php if ($err = gk_field_error('code')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-8">
                <label for="productName" class="gk-label">
                    Nama Produk <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="productName"
                    name="name"
                    class="form-control gk-input <?= gk_invalid_class('name') ?>"
                    value="<?= esc(old('name', $product['name'] ?? '')) ?>"
                    placeholder="Masukkan nama barang lengkap"
                    required
                >
                <?php if ($err = gk_field_error('name')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
                <label for="productCategory" class="gk-label">
                    Kategori <span class="text-danger">*</span>
                </label>
                <select id="productCategory" name="category_id" class="form-select gk-select <?= gk_invalid_class('category_id') ?>" required>
                    <option value="">Pilih Kategori...</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= ((string) old('category_id', $product['category_id'] ?? '') === (string) $cat['id']) ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($err = gk_field_error('category_id')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
                <label for="productUnit" class="gk-label">
                    Satuan <span class="text-danger">*</span>
                </label>
                <select id="productUnit" name="unit_id" class="form-select gk-select <?= gk_invalid_class('unit_id') ?>" required>
                    <option value="">Pilih Satuan...</option>
                    <?php foreach ($units as $unit): ?>
                        <option value="<?= (int) $unit['id'] ?>" <?= ((string) old('unit_id', $product['unit_id'] ?? '') === (string) $unit['id']) ? 'selected' : '' ?>>
                            <?= esc($unit['name']) ?> (<?= esc($unit['code']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($err = gk_field_error('unit_id')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="gk-form-section-title">Harga, Stok &amp; Keterangan</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <label for="purchasePrice" class="gk-label">Harga Beli (Rp)</label>
                <input
                    type="number"
                    id="purchasePrice"
                    name="purchase_price"
                    class="form-control gk-input tabular-nums <?= gk_invalid_class('purchase_price') ?>"
                    value="<?= esc(old('purchase_price', $product['purchase_price'] ?? '0')) ?>"
                    min="0"
                    step="1"
                >
                <?php if ($err = gk_field_error('purchase_price')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
                <span class="gk-form-hint">Digunakan sebagai referensi nilai persediaan barang.</span>
            </div>

            <div class="col-12 col-md-6">
                <label for="stockMinimum" class="gk-label">Batas Minimum Stok</label>
                <input
                    type="number"
                    id="stockMinimum"
                    name="stock_minimum"
                    class="form-control gk-input tabular-nums <?= gk_invalid_class('stock_minimum') ?>"
                    value="<?= esc(old('stock_minimum', $product['stock_minimum'] ?? '0')) ?>"
                    min="0"
                    step="1"
                >
                <?php if ($err = gk_field_error('stock_minimum')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
                <span class="gk-form-hint">Sistem memberi peringatan Low Stock jika stok mencapai batas ini.</span>
            </div>

            <div class="col-12">
                <label for="productDescription" class="gk-label">Deskripsi Produk</label>
                <textarea
                    id="productDescription"
                    name="description"
                    class="form-control gk-textarea"
                    rows="3"
                    placeholder="Spesifikasi singkat, lokasi rak, atau catatan barang (opsional)"
                ><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
            </div>

            <div class="col-12">
                <div class="form-check form-switch gk-form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        id="is_active"
                        <?= ((string) old('is_active', $product['is_active'] ?? 1) === '1') ? 'checked' : '' ?>
                    >
                    <label class="form-check-label fw-medium ms-1" for="is_active">
                        Status Aktif <span class="text-muted small fw-normal">(Dapat dipilih saat transaksi barang masuk/keluar)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="gk-form-actions">
            <a href="<?= site_url('/products') ?>" class="gk-btn gk-btn-outline">Batal</a>
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' ?></span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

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

    <form method="post" action="<?= isset($product) ? site_url('/products/update/' . $product['id']) : site_url('/products/create') ?>" data-gk-submit>
        <?= csrf_field() ?>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="productCode" class="form-label small fw-semibold">Kode Barang (SKU) <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="productCode"
                    name="code"
                    class="form-control gk-input font-mono-code <?= isset($errs['code']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('code', $product['code'] ?? '')) ?>"
                    required
                >
                <?php if (isset($errs['code'])): ?>
                    <div class="invalid-feedback"><?= esc($errs['code']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <label for="productName" class="form-label small fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="productName"
                    name="name"
                    class="form-control gk-input <?= isset($errs['name']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('name', $product['name'] ?? '')) ?>"
                    required
                >
                <?php if (isset($errs['name'])): ?>
                    <div class="invalid-feedback"><?= esc($errs['name']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="productCategory" class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select
                    id="productCategory"
                    name="category_id"
                    class="form-select gk-input <?= isset($errs['category_id']) ? 'is-invalid' : '' ?>"
                    required
                >
                    <option value="">Pilih Kategori...</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (old('category_id', $product['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errs['category_id'])): ?>
                    <div class="invalid-feedback"><?= esc($errs['category_id']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="productUnit" class="form-label small fw-semibold">Satuan <span class="text-danger">*</span></label>
                <select
                    id="productUnit"
                    name="unit_id"
                    class="form-select gk-input <?= isset($errs['unit_id']) ? 'is-invalid' : '' ?>"
                    required
                >
                    <option value="">Pilih Satuan...</option>
                    <?php foreach ($units as $unit): ?>
                        <option value="<?= $unit['id'] ?>" <?= (old('unit_id', $product['unit_id'] ?? '') == $unit['id']) ? 'selected' : '' ?>>
                            <?= esc($unit['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errs['unit_id'])): ?>
                    <div class="invalid-feedback"><?= esc($errs['unit_id']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="productPrice" class="form-label small fw-semibold">Harga Beli (Rp)</label>
                <input
                    type="number"
                    id="productPrice"
                    name="purchase_price"
                    class="form-control gk-input tabular-nums <?= isset($errs['purchase_price']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('purchase_price', $product['purchase_price'] ?? '0')) ?>"
                    min="0"
                >
                <?php if (isset($errs['purchase_price'])): ?>
                    <div class="invalid-feedback"><?= esc($errs['purchase_price']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="productStockMin" class="form-label small fw-semibold">Batas Minimum Stok</label>
                <input
                    type="number"
                    id="productStockMin"
                    name="stock_minimum"
                    aria-describedby="productStockMinHelp"
                    class="form-control gk-input tabular-nums <?= isset($errs['stock_minimum']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('stock_minimum', $product['stock_minimum'] ?? '0')) ?>"
                    min="0"
                >
                <?php if (isset($errs['stock_minimum'])): ?>
                    <div class="invalid-feedback"><?= esc($errs['stock_minimum']) ?></div>
                <?php endif; ?>
                <div id="productStockMinHelp" class="form-text small">Sistem memberi peringatan jika stok menyentuh batas ini.</div>
            </div>
        </div>

        <div class="mb-3">
            <label for="productDescription" class="form-label small fw-semibold">Deskripsi Barang</label>
            <textarea id="productDescription" name="description" class="form-control gk-input" rows="3"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
        </div>

        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= (old('is_active', $product['is_active'] ?? 1) == 1) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="is_active">Status Aktif (Dapat dipilih saat transaksi)</label>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check-lg"></i>
                <span>Simpan Barang</span>
            </button>
            <a href="<?= site_url('/products') ?>" class="gk-btn gk-btn-subtle">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><?= esc($title) ?></h4>
    <a href="<?= site_url('/products') ?>" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card border-0 shadow-sm" style="max-width: 800px;">
    <div class="card-body">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= isset($product) ? site_url('/products/update/'.$product['id']) : site_url('/products/create') ?>">
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kode Produk (SKU) <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" value="<?= esc(old('code', $product['code'] ?? '')) ?>" required>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $product['name'] ?? '')) ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Pilih Kategori...</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (old('category_id', $product['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan <span class="text-danger">*</span></label>
                    <select name="unit_id" class="form-select" required>
                        <option value="">Pilih Satuan...</option>
                        <?php foreach($units as $unit): ?>
                            <option value="<?= $unit['id'] ?>" <?= (old('unit_id', $product['unit_id'] ?? '') == $unit['id']) ? 'selected' : '' ?>><?= esc($unit['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Beli (Rp)</label>
                    <input type="number" name="purchase_price" class="form-control" value="<?= esc(old('purchase_price', $product['purchase_price'] ?? '0')) ?>" min="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Batas Minimum Stok</label>
                    <input type="number" name="stock_minimum" class="form-control" value="<?= esc(old('stock_minimum', $product['stock_minimum'] ?? '0')) ?>" min="0">
                    <small class="text-muted">Sistem akan memberi peringatan jika stok di bawah angka ini.</small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Produk</label>
                <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
            </div>

            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= (old('is_active', $product['is_active'] ?? 1) == 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">Status Aktif (Dapat dipilih saat transaksi)</label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
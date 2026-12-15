<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><?= esc($title) ?></h4>
    <a href="<?= site_url('/suppliers') ?>" class="btn btn-secondary btn-sm">Kembali</a>
</div>
<div class="card border-0 shadow-sm" style="max-width: 800px;">
    <div class="card-body">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger"><?php foreach (session()->getFlashdata('errors') as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div>
        <?php endif; ?>
        <form method="post" action="<?= isset($supplier) ? site_url('/suppliers/update/'.$supplier['id']) : site_url('/suppliers/create') ?>">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kode Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" value="<?= esc(old('code', $supplier['code'] ?? '')) ?>" required>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $supplier['name'] ?? '')) ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nama Kontak (PIC)</label>
                    <input type="text" name="contact_name" class="form-control" value="<?= esc(old('contact_name', $supplier['contact_name'] ?? '')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" value="<?= esc(old('phone', $supplier['phone'] ?? '')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $supplier['email'] ?? '')) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="2"><?= esc(old('address', $supplier['address'] ?? '')) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="notes" class="form-control" rows="2"><?= esc(old('notes', $supplier['notes'] ?? '')) ?></textarea>
            </div>
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= (old('is_active', $supplier['is_active'] ?? 1) == 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">Status Aktif</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
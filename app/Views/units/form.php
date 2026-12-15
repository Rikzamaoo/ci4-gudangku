<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><?= esc($title) ?></h4>
    <a href="<?= site_url('/units') ?>" class="btn btn-secondary btn-sm">Kembali</a>
</div>
<div class="card border-0 shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger"><?php foreach (session()->getFlashdata('errors') as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div>
        <?php endif; ?>
        <form method="post" action="<?= isset($unit) ? site_url('/units/update/'.$unit['id']) : site_url('/units/create') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Kode Satuan <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control" value="<?= esc(old('code', $unit['code'] ?? '')) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Satuan <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name', $unit['name'] ?? '')) ?>" required>
            </div>
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= (old('is_active', $unit['is_active'] ?? 1) == 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">Status Aktif</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
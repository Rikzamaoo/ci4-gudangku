<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isEdit = isset($user); ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/users') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Manajemen User</span>
    </a>
</div>

<div class="gk-card" style="max-width: 760px;">
    <?= $this->include('layouts/partials/form_errors') ?>

    <form
        method="post"
        action="<?= $isEdit ? site_url('/users/update/' . $user['id']) : site_url('/users/create') ?>"
        data-gk-submit
    >
        <?= csrf_field() ?>

        <div class="gk-form-section-title">Identitas Akun</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <label for="userName" class="gk-label">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="userName"
                    name="name"
                    class="form-control gk-input <?= gk_invalid_class('name') ?>"
                    value="<?= esc(old('name', $user['name'] ?? '')) ?>"
                    placeholder="cth: Ahmad Pratama"
                    required
                    autofocus
                >
                <?php if ($err = gk_field_error('name')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
                <label for="userUsername" class="gk-label">
                    Username <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="userUsername"
                    name="username"
                    class="form-control gk-input font-mono-code <?= gk_invalid_class('username') ?>"
                    value="<?= esc(old('username', $user['username'] ?? '')) ?>"
                    placeholder="cth: petugas_gudang"
                    required
                >
                <?php if ($err = gk_field_error('username')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
                <label for="userEmail" class="gk-label">
                    Email <span class="text-danger">*</span>
                </label>
                <input
                    type="email"
                    id="userEmail"
                    name="email"
                    class="form-control gk-input <?= gk_invalid_class('email') ?>"
                    value="<?= esc(old('email', $user['email'] ?? '')) ?>"
                    placeholder="nama@gudangku.local"
                    required
                >
                <?php if ($err = gk_field_error('email')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
                <label for="userRole" class="gk-label">
                    Role Pengguna <span class="text-danger">*</span>
                </label>
                <select id="userRole" name="role_id" class="form-select gk-select <?= gk_invalid_class('role_id') ?>" required>
                    <option value="">Pilih Role...</option>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= (int) $r['id'] ?>" <?= ((string) old('role_id', $user['role_id'] ?? '') === (string) $r['id']) ? 'selected' : '' ?>>
                            <?= esc(ucfirst((string) $r['name'])) ?> — <?= esc($r['description'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($err = gk_field_error('role_id')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="gk-form-section-title">Keamanan &amp; Status</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <label for="userPassword" class="gk-label">
                    <?= $isEdit ? 'Password Baru (Opsional)' : 'Password <span class="text-danger">*</span>' ?>
                </label>
                <input
                    type="password"
                    id="userPassword"
                    name="password"
                    class="form-control gk-input <?= gk_invalid_class('password') ?>"
                    placeholder="<?= $isEdit ? 'Kosongkan jika tidak mengubah password' : 'Minimal 6 karakter' ?>"
                    <?= $isEdit ? '' : 'required' ?>
                >
                <?php if ($err = gk_field_error('password')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
                <label for="userPasswordConfirm" class="gk-label">
                    <?= $isEdit ? 'Konfirmasi Password Baru' : 'Konfirmasi Password <span class="text-danger">*</span>' ?>
                </label>
                <input
                    type="password"
                    id="userPasswordConfirm"
                    name="password_confirm"
                    class="form-control gk-input <?= gk_invalid_class('password_confirm') ?>"
                    placeholder="Ulangi password"
                    <?= $isEdit ? '' : 'required' ?>
                >
                <?php if ($err = gk_field_error('password_confirm')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <div class="form-check form-switch gk-form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        id="is_active"
                        <?= ((string) old('is_active', $user['is_active'] ?? 1) === '1') ? 'checked' : '' ?>
                    >
                    <label class="form-check-label fw-medium ms-1" for="is_active">
                        Akun Aktif <span class="text-muted small fw-normal">(Pengguna dapat login ke sistem Gudangku)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="gk-form-actions">
            <a href="<?= site_url('/users') ?>" class="gk-btn gk-btn-outline">Batal</a>
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span><?= $isEdit ? 'Simpan Perubahan' : 'Buat Akun User' ?></span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

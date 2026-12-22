<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="gk-card" style="max-width: 720px;">
    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--gk-border-subtle) !important;">
        <span class="gk-avatar" style="width: 52px; height: 52px; font-size: 1.1rem;">
            <?= esc(strtoupper(substr(trim((string) $user['name']), 0, 2))) ?>
        </span>
        <div>
            <h2 class="h5 fw-semibold mb-1"><?= esc($user['name']) ?></h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="gk-code-pill">@<?= esc($user['username']) ?></span>
                <span class="gk-pill gk-pill-primary">
                    <?= esc(($user['role_name'] ?? '') === 'admin' ? 'Administrator' : 'Petugas Gudang') ?>
                </span>
            </div>
        </div>
    </div>

    <?= $this->include('layouts/partials/form_errors') ?>

    <form method="post" action="<?= site_url('/profile/update') ?>" data-gk-submit>
        <?= csrf_field() ?>

        <div class="gk-form-section-title">Informasi Profil</div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <label for="profileName" class="gk-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="profileName"
                    name="name"
                    class="form-control gk-input <?= gk_invalid_class('name') ?>"
                    value="<?= esc(old('name', $user['name'])) ?>"
                    required
                >
                <?php if ($err = gk_field_error('name')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-6">
                <label for="profileEmail" class="gk-label">Email <span class="text-danger">*</span></label>
                <input
                    type="email"
                    id="profileEmail"
                    name="email"
                    class="form-control gk-input <?= gk_invalid_class('email') ?>"
                    value="<?= esc(old('email', $user['email'])) ?>"
                    required
                >
                <?php if ($err = gk_field_error('email')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="gk-form-section-title">Ubah Password (Opsional)</div>

        <div class="row g-3 mb-4">
            <div class="col-12">
                <label for="currentPassword" class="gk-label">Password Saat Ini</label>
                <input
                    type="password"
                    id="currentPassword"
                    name="current_password"
                    class="form-control gk-input <?= gk_invalid_class('current_password') ?>"
                    placeholder="Isi hanya jika ingin mengubah password"
                >
                <?php if ($err = gk_field_error('current_password')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-6">
                <label for="newPassword" class="gk-label">Password Baru</label>
                <input
                    type="password"
                    id="newPassword"
                    name="new_password"
                    class="form-control gk-input <?= gk_invalid_class('new_password') ?>"
                    placeholder="Minimal 6 karakter"
                >
                <?php if ($err = gk_field_error('new_password')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-6">
                <label for="newPasswordConfirm" class="gk-label">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    id="newPasswordConfirm"
                    name="new_password_confirm"
                    class="form-control gk-input <?= gk_invalid_class('new_password_confirm') ?>"
                    placeholder="Ulangi password baru"
                >
                <?php if ($err = gk_field_error('new_password_confirm')): ?>
                    <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="gk-form-actions">
            <a href="<?= site_url('/dashboard') ?>" class="gk-btn gk-btn-outline">Kembali</a>
            <button type="submit" class="gk-btn gk-btn-primary" data-loading-text="Menyimpan...">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span>Simpan Profil</span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

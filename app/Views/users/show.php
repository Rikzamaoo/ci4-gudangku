<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isSelf      = (int) session()->get('user_id') === (int) $user['id'];
    $isAdminRole = ($user['role_name'] ?? '') === 'admin';
    $isActive    = (int) ($user['is_active'] ?? 0) === 1;
    $isLastAdmin = $isAdminRole && $isActive && ((int) ($admin_count ?? 0) <= 1);
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="<?= site_url('/users') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Manajemen User</span>
    </a>
    <div class="d-flex gap-2">
        <a href="<?= site_url('/users/edit/' . $user['id']) ?>" class="gk-btn gk-btn-primary gk-btn-sm">
            <i class="bi bi-pencil" aria-hidden="true"></i>
            <span>Edit Pengguna</span>
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="gk-card h-100">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--gk-border-subtle) !important;">
                <span class="gk-avatar" style="width: 52px; height: 52px; font-size: 1.1rem;">
                    <?= esc(strtoupper(substr(trim((string) $user['name']), 0, 2))) ?>
                </span>
                <div>
                    <h2 class="h5 fw-semibold mb-1"><?= esc($user['name']) ?></h2>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="gk-code-pill">@<?= esc($user['username']) ?></span>
                        <span class="gk-pill <?= $isAdminRole ? 'gk-pill-primary' : 'gk-pill-neutral' ?>">
                            <?= esc($isAdminRole ? 'Admin' : 'Petugas Gudang') ?>
                        </span>
                        <span class="gk-pill <?= $isActive ? 'gk-pill-success' : 'gk-pill-danger' ?>">
                            <span class="gk-pill-dot" aria-hidden="true"></span>
                            <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="row g-3 small">
                <div class="col-12 col-sm-6">
                    <div class="text-muted mb-1">Email</div>
                    <div class="fw-semibold"><?= esc($user['email']) ?></div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="text-muted mb-1">Login Terakhir</div>
                    <div class="fw-semibold tabular-nums">
                        <?= ! empty($user['last_login_at']) ? date('d/m/Y H:i', strtotime((string) $user['last_login_at'])) : 'Belum pernah login' ?>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="text-muted mb-1">Dibuat Pada</div>
                    <div class="fw-semibold tabular-nums">
                        <?= ! empty($user['created_at']) ? date('d/m/Y H:i', strtotime((string) $user['created_at'])) : '-' ?>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="text-muted mb-1">Deskripsi Role</div>
                    <div class="fw-semibold"><?= esc($user['role_description'] ?? '-') ?></div>
                </div>
            </div>

            <?php if ($isLastAdmin): ?>
                <div class="alert gk-alert gk-alert-info mt-4 mb-0 small d-flex align-items-center gap-2">
                    <i class="bi bi-shield-lock flex-shrink-0" aria-hidden="true"></i>
                    <span>Akun ini adalah satu-satunya Admin aktif saat ini sehingga dilindungi dari penonaktifan atau penghapusan.</span>
                </div>
            <?php elseif (! $isSelf): ?>
                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top" style="border-color: var(--gk-border-subtle) !important;">
                    <form
                        action="<?= site_url('/users/toggle-status/' . $user['id']) ?>"
                        method="post"
                        data-gk-confirm
                        data-gk-confirm-title="<?= $isActive ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>"
                        data-gk-confirm-message="Ubah status keaktifan akun &ldquo;<?= esc($user['name']) ?>&rdquo;?"
                        data-gk-confirm-btn="<?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>"
                    >
                        <?= csrf_field() ?>
                        <button type="submit" class="gk-btn gk-btn-outline gk-btn-sm">
                            <i class="bi <?= $isActive ? 'bi-person-slash' : 'bi-person-check' ?>" aria-hidden="true"></i>
                            <span><?= $isActive ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?></span>
                        </button>
                    </form>

                    <form
                        action="<?= site_url('/users/delete/' . $user['id']) ?>"
                        method="post"
                        data-gk-confirm
                        data-gk-confirm-title="Hapus Akun Pengguna"
                        data-gk-confirm-message="Akun &ldquo;<?= esc($user['name']) ?>&rdquo; akan dihapus dari daftar pengguna aktif. Lanjutkan?"
                        data-gk-confirm-btn="Ya, Hapus"
                    >
                        <?= csrf_field() ?>
                        <button type="submit" class="gk-btn gk-btn-danger-soft gk-btn-sm">
                            <i class="bi bi-trash" aria-hidden="true"></i>
                            <span>Hapus Akun</span>
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="gk-card h-100">
            <h2 class="h6 fw-semibold mb-1">Reset Password Pengguna</h2>
            <p class="small text-secondary mb-3">Tetapkan password baru secara langsung untuk akun ini.</p>

            <?= $this->include('layouts/partials/form_errors') ?>

            <form method="post" action="<?= site_url('/users/reset-password/' . $user['id']) ?>" data-gk-submit>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="resetNewPassword" class="gk-label">Password Baru <span class="text-danger">*</span></label>
                    <input
                        type="password"
                        id="resetNewPassword"
                        name="new_password"
                        class="form-control gk-input <?= gk_invalid_class('new_password') ?>"
                        placeholder="Minimal 6 karakter"
                        required
                    >
                    <?php if ($err = gk_field_error('new_password')): ?>
                        <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="resetConfirmPassword" class="gk-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <input
                        type="password"
                        id="resetConfirmPassword"
                        name="new_password_confirm"
                        class="form-control gk-input <?= gk_invalid_class('new_password_confirm') ?>"
                        placeholder="Ulangi password baru"
                        required
                    >
                    <?php if ($err = gk_field_error('new_password_confirm')): ?>
                        <div class="invalid-feedback d-block"><?= esc($err) ?></div>
                    <?php endif; ?>
                </div>
                <button type="submit" class="gk-btn gk-btn-primary w-100" data-loading-text="Mereset...">
                    <i class="bi bi-key" aria-hidden="true"></i>
                    <span>Reset Password</span>
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Gudangku WMS</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/gudangku-logo.svg') ?>?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/img/gudangku-favicon-32.png') ?>?v=2">
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="<?= base_url('assets/css/gudangku-tokens.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/gudangku-app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/gudangku-app.css') ?: '1' ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center p-3" style="min-height: 100vh;">

<div class="w-100 gk-standalone-page" style="max-width: 420px;">
    <div class="text-center mb-4">
        <img src="<?= base_url('assets/img/gudangku-logo.svg') ?>" alt="Logo Gudangku" class="mb-3" width="44" height="44" style="border-radius: 12px;">
        <h1 class="h4 fw-semibold mb-1" style="letter-spacing: -0.015em;">Masuk ke Gudangku</h1>
        <p class="small text-secondary mb-0">Sistem Manajemen Inventaris &amp; Stok Gudang</p>
    </div>

    <div class="gk-card p-4">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert gk-alert gk-alert-danger gk-shake small d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert gk-alert gk-alert-danger gk-shake small mb-3" role="alert">
                <?php foreach (session()->getFlashdata('errors') as $e): ?>
                    <div>&bull; <?= esc($e) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="gkLoginForm" method="post" action="<?= site_url('/login') ?>" data-gk-submit>
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="loginInput" class="gk-label">Username atau Email</label>
                <input
                    type="text"
                    id="loginInput"
                    name="login"
                    class="form-control gk-input"
                    value="<?= esc(old('login')) ?>"
                    placeholder="admin@gudangku.local"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label for="passwordInput" class="gk-label">Password</label>
                <div class="position-relative">
                    <input
                        type="password"
                        id="passwordInput"
                        name="password"
                        class="form-control gk-input pe-5"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    <button
                        type="button"
                        id="togglePasswordBtn"
                        class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-muted text-decoration-none px-3"
                        aria-label="Tampilkan atau sembunyikan password"
                        aria-pressed="false"
                    >
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="gk-btn gk-btn-primary w-100" data-loading-text="Memverifikasi...">
                <span>Masuk ke Sistem</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <?php if (defined('ENVIRONMENT') && ENVIRONMENT !== 'production'): ?>
            <div class="mt-4 pt-3 border-top" style="border-color: var(--gk-border) !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-medium text-secondary">Akses Cepat Demo</span>
                    <span class="font-mono-code text-muted" style="font-size: 0.75rem;">Lokal</span>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <button
                            type="button"
                            class="gk-btn gk-btn-subtle w-100 px-2"
                            data-demo-login="admin@gudangku.local"
                            data-demo-pass="Admin123!"
                            title="Login instan sebagai Admin"
                        >
                            <i class="bi bi-shield-lock text-secondary"></i>
                            <span>Admin</span>
                        </button>
                    </div>
                    <div class="col-6">
                        <button
                            type="button"
                            class="gk-btn gk-btn-subtle w-100 px-2"
                            data-demo-login="petugas@gudangku.local"
                            data-demo-pass="Petugas123!"
                            title="Login instan sebagai Petugas Gudang"
                        >
                            <i class="bi bi-person-badge text-secondary"></i>
                            <span>Petugas</span>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <p class="text-center text-muted small mt-4 mb-0">
        Gudangku WMS · CodeIgniter 4
    </p>
</div>

<script src="<?= base_url('assets/js/gudangku-ui.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/gudangku-ui.js') ?: '1' ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const pwdInput = document.getElementById('passwordInput');
    if (toggleBtn && pwdInput) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', String(isHidden));
            toggleBtn.innerHTML = isHidden ? '<i class="bi bi-eye-slash" aria-hidden="true"></i>' : '<i class="bi bi-eye" aria-hidden="true"></i>';
        });
    }

    // 1-Click Demo Login (non-production only)
    const loginForm = document.getElementById('gkLoginForm');
    const loginInput = document.getElementById('loginInput');
    document.querySelectorAll('[data-demo-login]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!loginForm || !loginInput || !pwdInput) return;
            loginInput.value = btn.getAttribute('data-demo-login') || '';
            pwdInput.value = btn.getAttribute('data-demo-pass') || '';
            if (typeof loginForm.requestSubmit === 'function') {
                loginForm.requestSubmit();
            } else {
                loginForm.submit();
            }
        });
    });
});
</script>
</body>
</html>

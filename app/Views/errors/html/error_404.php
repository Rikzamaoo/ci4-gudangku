<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 &mdash; Halaman Tidak Ditemukan | Gudangku WMS</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/gudangku-logo.svg') ?>?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/img/gudangku-favicon-32.png') ?>?v=2">
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="<?= base_url('assets/css/gudangku-tokens.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/gudangku-app.css') ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center p-3" style="min-height: 100vh;">

<main class="gk-card text-center p-4 p-sm-5 w-100" style="max-width: 480px;">
    <div class="gk-kpi-icon mx-auto mb-3" style="width: 56px; height: 56px; background: var(--gk-primary-soft); color: var(--gk-primary); font-size: 1.5rem; border-radius: 16px;" aria-hidden="true">
        <i class="bi bi-compass"></i>
    </div>
    <h1 class="h2 fw-semibold mb-2 tabular-nums">404 &mdash; Halaman Tidak Ditemukan</h1>
    <p class="small text-secondary mb-4">
        <?php if (defined('ENVIRONMENT') && ENVIRONMENT !== 'production' && ! empty($message)) : ?>
            <?= nl2br(esc($message)) ?>
        <?php else : ?>
            Halaman atau rute yang Anda tuju tidak tersedia atau telah dipindahkan.
        <?php endif; ?>
    </p>
    <a href="<?= site_url('/dashboard') ?>" class="gk-btn gk-btn-primary">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Dashboard</span>
    </a>
</main>

</body>
</html>

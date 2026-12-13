<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Gudangku') ?> — Gudangku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 240px;
            --primary: #1e293b;
            --primary-hover: #334155;
        }
        body { background: #f1f5f9; }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--primary);
            position: fixed; top: 0; left: 0;
            padding-top: 1rem;
            z-index: 1030;
        }
        .sidebar .brand {
            color: #fff; font-size: 1.15rem; font-weight: 600;
            padding: .75rem 1.25rem; display: block; text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,.08); margin-bottom: .5rem;
        }
        .sidebar a.nav-link {
            color: #cbd5e1; padding: .55rem 1.25rem;
            font-size: .9rem; border-radius: 0;
        }
        .sidebar a.nav-link:hover,
        .sidebar a.nav-link.active { color: #fff; background: var(--primary-hover); }
        .sidebar .nav-section {
            color: #64748b; font-size: .7rem; text-transform: uppercase;
            letter-spacing: .05em; padding: 1rem 1.25rem .25rem;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 1.25rem 1.5rem;
            min-height: 100vh;
        }
        .topbar {
            background: #fff; border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1.5rem; margin: -1.25rem -1.5rem 1.25rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .2s; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
<aside class="sidebar" id="sidebar">
    <a href="<?= site_url('/dashboard') ?>" class="brand">
        <i class="bi bi-box-seam"></i> Gudangku
    </a>
    <nav class="nav flex-column">
        <a class="nav-link <?= (uri_string() === 'dashboard') ? 'active' : '' ?>" href="<?= site_url('/dashboard') ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <div class="nav-section">Master Data</div>
        <a class="nav-link <?= (str_starts_with(uri_string(),'products'))   ? 'active' : '' ?>" href="<?= site_url('/products')   ?>"><i class="bi bi-box me-2"></i> Produk</a>
        <a class="nav-link <?= (str_starts_with(uri_string(),'categories')) ? 'active' : '' ?>" href="<?= site_url('/categories') ?>"><i class="bi bi-tags me-2"></i> Kategori</a>
        <a class="nav-link <?= (str_starts_with(uri_string(),'units'))      ? 'active' : '' ?>" href="<?= site_url('/units')      ?>"><i class="bi bi-rulers me-2"></i> Satuan</a>
        <a class="nav-link <?= (str_starts_with(uri_string(),'suppliers'))  ? 'active' : '' ?>" href="<?= site_url('/suppliers')  ?>"><i class="bi bi-truck me-2"></i> Supplier</a>

        <div class="nav-section">Transaksi</div>
        <a class="nav-link <?= (str_starts_with(uri_string(),'stock-in'))   ? 'active' : '' ?>" href="<?= site_url('/stock-in')   ?>"><i class="bi bi-arrow-down-square me-2"></i> Barang Masuk</a>
        <a class="nav-link <?= (str_starts_with(uri_string(),'stock-out'))  ? 'active' : '' ?>" href="<?= site_url('/stock-out')  ?>"><i class="bi bi-arrow-up-square me-2"></i> Barang Keluar</a>

        <div class="nav-section">Monitoring</div>
        <a class="nav-link <?= (str_starts_with(uri_string(),'stock'))      ? 'active' : '' ?>" href="<?= site_url('/stock')      ?>"><i class="bi bi-clipboard-data me-2"></i> Monitoring Stok</a>
        <a class="nav-link <?= (str_starts_with(uri_string(),'reports'))    ? 'active' : '' ?>" href="<?= site_url('/reports')    ?>"><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan</a>

        <?php if (is_admin()): ?>
            <div class="nav-section">Sistem</div>
            <a class="nav-link <?= (str_starts_with(uri_string(),'users')) ? 'active' : '' ?>" href="<?= site_url('/users') ?>"><i class="bi bi-people me-2"></i> Pengguna</a>
        <?php endif; ?>
    </nav>
</aside>

<div class="main-content">
    <div class="topbar">
        <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="small text-muted">
                <?= esc(session()->get('name')) ?> ·
                <span class="badge bg-secondary"><?= esc(session()->get('role')) ?></span>
            </span>
            <a href="<?= site_url('/logout') ?>" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
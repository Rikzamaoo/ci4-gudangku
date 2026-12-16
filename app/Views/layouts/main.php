<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Gudangku') ?> — Gudangku WMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="<?= base_url('assets/css/gudangku-tokens.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/gudangku-app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/gudangku-app.css') ?: '1' ?>" rel="stylesheet">
</head>
<body>
<a href="#main-content" class="visually-hidden-focusable position-fixed top-0 start-0 m-2 gk-btn gk-btn-primary gk-btn-sm" style="z-index: 2100;">
    Lewati ke konten utama
</a>
<div class="gk-nav-progress" id="gkNavProgress" aria-hidden="true"></div>
<div class="gk-sidebar-backdrop" id="gkSidebarBackdrop"></div>

<div class="gk-shell">
    <!-- Sidebar -->
    <aside class="gk-sidebar" id="gkSidebar" aria-label="Navigasi utama">
        <a href="<?= site_url('/dashboard') ?>" class="gk-sidebar-brand">
            <span class="gk-brand-mark"><i class="bi bi-box-seam-fill"></i></span>
            <span class="gk-brand-text">Gudangku</span>
        </a>

        <nav class="nav flex-column">
            <div class="gk-nav-group-label">Menu</div>
            <a class="nav-link <?= (uri_string() === 'dashboard') ? 'active' : '' ?>" href="<?= site_url('/dashboard') ?>">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link <?= (str_starts_with(uri_string(), 'products')) ? 'active' : '' ?>" href="<?= site_url('/products') ?>">
                <i class="bi bi-box-seam"></i>
                <span>Data Barang</span>
            </a>
            <a class="nav-link <?= (str_starts_with(uri_string(), 'categories')) ? 'active' : '' ?>" href="<?= site_url('/categories') ?>">
                <i class="bi bi-tags"></i>
                <span>Kategori</span>
            </a>
            <a class="nav-link <?= (str_starts_with(uri_string(), 'units')) ? 'active' : '' ?>" href="<?= site_url('/units') ?>">
                <i class="bi bi-rulers"></i>
                <span>Satuan</span>
            </a>
            <a class="nav-link <?= (str_starts_with(uri_string(), 'suppliers')) ? 'active' : '' ?>" href="<?= site_url('/suppliers') ?>">
                <i class="bi bi-truck"></i>
                <span>Supplier</span>
            </a>

            <div class="gk-nav-group-label">Transaksi</div>
            <a class="nav-link <?= (str_starts_with(uri_string(), 'stock-in')) ? 'active' : '' ?>" href="<?= site_url('/stock-in') ?>">
                <i class="bi bi-box-arrow-in-down"></i>
                <span>Barang Masuk</span>
            </a>
            <a class="nav-link <?= (str_starts_with(uri_string(), 'stock-out')) ? 'active' : '' ?>" href="<?= site_url('/stock-out') ?>">
                <i class="bi bi-box-arrow-up"></i>
                <span>Barang Keluar</span>
            </a>

            <div class="gk-nav-group-label">Monitoring &amp; Sistem</div>
            <a class="nav-link <?= (str_starts_with(uri_string(), 'stock')) ? 'active' : '' ?>" href="<?= site_url('/stock') ?>">
                <i class="bi bi-activity"></i>
                <span>Monitoring Stok</span>
            </a>
            <a class="nav-link <?= (str_starts_with(uri_string(), 'reports')) ? 'active' : '' ?>" href="<?= site_url('/reports') ?>">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan</span>
            </a>
            <?php if (function_exists('is_admin') && is_admin()): ?>
                <a class="nav-link <?= (str_starts_with(uri_string(), 'users')) ? 'active' : '' ?>" href="<?= site_url('/users') ?>">
                    <i class="bi bi-people"></i>
                    <span>Manajemen User</span>
                </a>
            <?php endif; ?>
        </nav>

        <!-- Obsidian Quick Action / Role Card -->
        <div class="gk-sidebar-obsidian">
            <div class="gk-obsidian-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="gk-obsidian-icon mb-0">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <span class="gk-pill" style="background: rgba(255,255,255,0.12); color: #fff;">
                        <?= esc(ucfirst((string) (session()->get('role') ?? 'User'))) ?>
                    </span>
                </div>
                <div class="gk-obsidian-title mt-2">Aksi Cepat Gudang</div>
                <div class="gk-obsidian-desc">Catat pergerakan barang masuk &amp; keluar secara langsung.</div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url('/stock-in') ?>" class="gk-btn gk-btn-primary gk-btn-sm flex-fill px-2">
                        <i class="bi bi-box-arrow-in-down"></i>
                        <span>Masuk</span>
                    </a>
                    <a href="<?= site_url('/stock-out') ?>" class="gk-btn gk-btn-sm flex-fill px-2" style="background: rgba(255,255,255,0.12); color: #fff;">
                        <i class="bi bi-box-arrow-up"></i>
                        <span>Keluar</span>
                    </a>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="gk-main">
        <header class="gk-topbar" id="gkTopbar">
            <div class="d-flex align-items-center gap-3">
                <button
                    type="button"
                    class="gk-circle-btn d-lg-none"
                    id="gkSidebarToggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="gkSidebar"
                >
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="gk-page-title"><?= esc($title ?? 'Dashboard') ?></h1>
                    <?php
                        $hariId  = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
                        $bulanId = ['January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April','May'=>'Mei','June'=>'Juni','July'=>'Juli','August'=>'Agustus','September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'];
                        $tglId   = ($hariId[date('l')] ?? date('l')) . ', ' . date('j') . ' ' . ($bulanId[date('F')] ?? date('F')) . ' ' . date('Y');
                    ?>
                    <p class="gk-page-subtitle">
                        <?= esc($subtitle ?? $tglId) ?>
                    </p>
                </div>
            </div>

            <div class="gk-topbar-actions">
                <button
                    type="button"
                    class="gk-btn gk-btn-subtle gk-btn-sm d-none d-md-inline-flex rounded-pill px-3"
                    data-bs-toggle="modal"
                    data-bs-target="#gkSearchModal"
                    aria-label="Pencarian cepat menu (Ctrl+K)"
                >
                    <i class="bi bi-search"></i>
                    <span>Cari cepat</span>
                    <kbd class="ms-1 px-1 rounded border bg-white text-secondary" style="font-size: 0.68rem;">Ctrl+K</kbd>
                </button>
                <button
                    type="button"
                    class="gk-circle-btn d-md-none"
                    data-bs-toggle="modal"
                    data-bs-target="#gkSearchModal"
                    aria-label="Pencarian cepat menu (Ctrl+K)"
                    title="Pencarian Cepat (Ctrl+K)"
                >
                    <i class="bi bi-search"></i>
                </button>

                <div class="dropdown">
                    <button
                        type="button"
                        class="gk-circle-btn"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Notifikasi stok minimum"
                    >
                        <i class="bi bi-bell"></i>
                        <?php if (!empty($lowStockItems)): ?>
                            <span class="gk-notif-dot" aria-hidden="true"></span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-2 gk-notif-menu">
                        <div class="px-2 py-1 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small">Peringatan Stok</span>
                            <a href="<?= site_url('/stock') ?>" class="small text-decoration-none" style="color: var(--gk-primary);">Lihat Semua</a>
                        </div>
                        <hr class="my-1 border-light">
                        <?php if (!empty($lowStockItems)): ?>
                            <?php foreach ($lowStockItems as $item): ?>
                                <div class="px-2 py-2 d-flex justify-content-between align-items-center small">
                                    <div class="text-truncate pe-2">
                                        <div class="fw-semibold text-truncate"><?= esc($item['name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.72rem;">SKU: <?= esc($item['code']) ?></div>
                                    </div>
                                    <span class="gk-pill <?= ((int) $item['stock'] <= 0) ? 'gk-pill-danger' : 'gk-pill-warning' ?>">
                                        <?= (int) $item['stock'] ?> <?= esc($item['unit_code'] ?? '') ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="px-2 py-3 text-center text-muted small">
                                Semua stok dalam kondisi aman.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php
                    $userName = (string) (session()->get('name') ?? 'Pengguna');
                    $userRole = (string) (session()->get('role') ?? 'petugas');
                    $initials = strtoupper(substr(trim($userName), 0, 2));
                ?>
                <div class="dropdown">
                    <button
                        type="button"
                        class="gk-profile-trigger"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Menu akun pengguna"
                    >
                        <span class="gk-avatar"><?= esc($initials) ?></span>
                        <span class="gk-profile-meta text-start">
                            <span class="gk-profile-name d-block"><?= esc($userName) ?></span>
                            <span class="gk-profile-role d-block"><?= esc($userRole) ?></span>
                        </span>
                        <i class="bi bi-chevron-down text-muted ms-1 d-none d-sm-inline" style="font-size: 0.75rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 gk-profile-menu">
                        <li class="px-2 py-1">
                            <div class="fw-semibold small"><?= esc($userName) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?= esc(ucfirst($userRole)) ?> Gudang</div>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item rounded-3 small py-2 text-danger d-flex align-items-center gap-2" href="<?= site_url('/logout') ?>">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="gk-content" id="main-content" tabindex="-1">
            <?php if (!empty($breadcrumbs) && is_array($breadcrumbs)): ?>
                <nav class="gk-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?= site_url('/dashboard') ?>">Dashboard</a>
                    <?php foreach ($breadcrumbs as $crumb): ?>
                        <i class="bi bi-chevron-right" style="font-size: 0.68rem;" aria-hidden="true"></i>
                        <?php if (!empty($crumb['url'])): ?>
                            <a href="<?= esc($crumb['url']) ?>"><?= esc($crumb['label']) ?></a>
                        <?php else: ?>
                            <span aria-current="page"><?= esc($crumb['label']) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success gk-alert alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><?= esc(session()->getFlashdata('success')) ?></div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger gk-alert gk-shake alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?= esc(session()->getFlashdata('error')) ?></div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<!-- Quick Search Modal -->
<div class="modal fade" id="gkSearchModal" tabindex="-1" aria-labelledby="gkSearchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-body p-3">
                <h2 id="gkSearchModalLabel" class="visually-hidden">Pencarian Cepat Modul</h2>
                <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-2">
                    <i class="bi bi-search text-muted ms-2"></i>
                    <input
                        type="text"
                        id="gkQuickSearchInput"
                        class="form-control border-0 shadow-none"
                        placeholder="Cari modul (barang, kategori, satuan, supplier, stok)..."
                        aria-label="Cari modul"
                    >
                    <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;">ESC</span>
                </div>
                <div id="gkQuickSearchList" class="d-flex flex-column gap-1">
                    <a href="<?= site_url('/dashboard') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-grid-1x2 text-primary"></i> Dashboard Inventaris</span>
                        <span class="text-muted small">Ringkasan</span>
                    </a>
                    <a href="<?= site_url('/products') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-box-seam text-primary"></i> Data Barang</span>
                        <span class="text-muted small">Master</span>
                    </a>
                    <a href="<?= site_url('/categories') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-tags text-primary"></i> Kategori</span>
                        <span class="text-muted small">Master</span>
                    </a>
                    <a href="<?= site_url('/units') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-rulers text-primary"></i> Satuan</span>
                        <span class="text-muted small">Master</span>
                    </a>
                    <a href="<?= site_url('/suppliers') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-truck text-primary"></i> Supplier</span>
                        <span class="text-muted small">Master</span>
                    </a>
                    <a href="<?= site_url('/stock-in') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-box-arrow-in-down text-primary"></i> Barang Masuk</span>
                        <span class="text-muted small">Transaksi</span>
                    </a>
                    <a href="<?= site_url('/stock-out') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-box-arrow-up text-primary"></i> Barang Keluar</span>
                        <span class="text-muted small">Transaksi</span>
                    </a>
                    <a href="<?= site_url('/stock') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-activity text-primary"></i> Monitoring Stok</span>
                        <span class="text-muted small">Monitoring</span>
                    </a>
                    <a href="<?= site_url('/reports') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-file-earmark-bar-graph text-primary"></i> Laporan Inventaris</span>
                        <span class="text-muted small">Laporan</span>
                    </a>
                    <?php if (function_exists('is_admin') && is_admin()): ?>
                        <a href="<?= site_url('/users') ?>" data-search-item class="gk-stat-row text-decoration-none text-dark">
                            <span class="d-flex align-items-center gap-2"><i class="bi bi-people text-primary"></i> Manajemen User</span>
                            <span class="text-muted small">Sistem</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Shared Delete Confirmation Modal -->
<div class="modal fade" id="gkDeleteModal" tabindex="-1" aria-labelledby="gkDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="gk-kpi-icon" style="background: var(--gk-danger-bg); color: var(--gk-danger); flex-shrink: 0;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </span>
                    <div>
                        <h2 id="gkDeleteModalLabel" class="h6 fw-bold mb-0">Konfirmasi Hapus Data</h2>
                        <p class="small text-secondary mb-0">Tindakan ini tidak dapat dibatalkan langsung.</p>
                    </div>
                </div>
                <p class="small mb-2">
                    Anda yakin ingin menghapus <strong id="gkDeleteItemName">item ini</strong>?
                </p>
                <p id="gkDeleteItemHint" class="small text-secondary bg-light rounded-3 p-2 mb-3 d-none"></p>
                <form id="gkDeleteForm" method="post" action="" data-gk-submit>
                    <?= csrf_field() ?>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="gk-btn gk-btn-subtle gk-btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="gk-btn gk-btn-danger gk-btn-sm" data-loading-text="Menghapus...">
                            <i class="bi bi-trash"></i>
                            <span>Ya, Hapus</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/gudangku-ui.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/gudangku-ui.js') ?: '1' ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>

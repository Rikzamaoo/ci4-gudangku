<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $hasFilter = ! empty($search) || ! empty($category_filter) || ! empty($stock_status_filter);
    $stockStatusFilter = $stock_status_filter ?? '';
?>

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/products') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari SKU atau nama produk"
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari kode SKU atau nama produk"
                >
            </div>

            <select name="category" class="gk-filter-select" style="min-height: 44px;" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ((string) ($category_filter ?? '') === (string) $cat['id']) ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="stock_status" class="gk-filter-select" style="min-height: 44px;" aria-label="Filter kondisi stok">
                <option value="">Semua Kondisi Stok</option>
                <option value="normal" <?= ($stockStatusFilter === 'normal') ? 'selected' : '' ?>>Stok Normal</option>
                <option value="low" <?= ($stockStatusFilter === 'low') ? 'selected' : '' ?>>Low Stock</option>
                <option value="out" <?= ($stockStatusFilter === 'out') ? 'selected' : '' ?>>Out of Stock</option>
            </select>

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-funnel" aria-hidden="true"></i>
                <span>Filter</span>
            </button>

            <?php if ($hasFilter): ?>
                <a href="<?= site_url('/products') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>

        <?php if (is_admin()): ?>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('/products/import') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-file-earmark-arrow-up" aria-hidden="true"></i>
                    <span>Import CSV</span>
                </a>
                <a href="<?= site_url('/products/new') ?>" class="gk-btn gk-btn-primary">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Produk</span>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (! empty($products)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">SKU</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Kategori &amp; Satuan</th>
                        <th scope="col" class="text-end">Harga Beli</th>
                        <th scope="col">Stok Saat Ini</th>
                        <th scope="col">Status</th>
                        <?php if (is_admin()): ?>
                            <th scope="col" class="text-end" style="width: 112px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $row): ?>
                        <?php
                            $stock    = (int) $row['stock'];
                            $stockMin = (int) $row['stock_minimum'];
                            $unitLabel = $row['unit_code'] ?? $row['unit_name'] ?? '';
                            if ($stock <= 0) {
                                $stockPillClass = 'gk-pill-danger';
                                $stockLabel     = 'Out of Stock';
                            } elseif ($stock <= $stockMin) {
                                $stockPillClass = 'gk-pill-warning';
                                $stockLabel     = 'Low Stock';
                            } else {
                                $stockPillClass = 'gk-pill-success';
                                $stockLabel     = 'Normal';
                            }
                        ?>
                        <tr>
                            <td>
                                <span class="gk-code-pill"><?= esc($row['code']) ?></span>
                            </td>
                            <td>
                                <a href="<?= site_url('/products/show/' . $row['id']) ?>" class="fw-semibold text-dark text-decoration-none">
                                    <?= esc($row['name']) ?>
                                </a>
                                <?php if (! empty($row['description'])): ?>
                                    <div class="text-muted small text-truncate" style="max-width: 280px;">
                                        <?= esc($row['description']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-medium"><?= esc($row['category_name'] ?? '-') ?></div>
                                <div class="text-muted small"><?= esc($row['unit_name'] ?? '-') ?></div>
                            </td>
                            <td class="text-end tabular-nums fw-medium text-nowrap">
                                <?= gk_format_rupiah($row['purchase_price'] ?? 0) ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-semibold tabular-nums" style="font-size: 1rem;">
                                        <?= number_format($stock, 0, ',', '.') ?>
                                    </span>
                                    <?php if ($unitLabel !== ''): ?>
                                        <span class="text-muted small"><?= esc($unitLabel) ?></span>
                                    <?php endif; ?>
                                    <span class="gk-pill <?= $stockPillClass ?>">
                                        <span class="gk-pill-dot" aria-hidden="true"></span>
                                        <?= $stockLabel ?>
                                    </span>
                                </div>
                                <div class="text-muted tabular-nums" style="font-size: 0.74rem;">
                                    Min: <?= number_format($stockMin, 0, ',', '.') ?>
                                </div>
                            </td>
                            <td>
                                <?php if (! empty($row['is_active'])): ?>
                                    <span class="gk-pill gk-pill-success">
                                        <span class="gk-pill-dot" aria-hidden="true"></span>
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="gk-pill gk-pill-neutral">
                                        <span class="gk-pill-dot" aria-hidden="true"></span>
                                        Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <?php if (is_admin()): ?>
                                <td class="text-end">
                                    <div class="gk-table-actions">
                                        <a
                                            href="<?= site_url('/products/show/' . $row['id']) ?>"
                                            class="gk-btn-icon"
                                            title="Detail produk <?= esc($row['name']) ?>"
                                            aria-label="Detail produk <?= esc($row['name']) ?>"
                                        >
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </a>
                                        <a
                                            href="<?= site_url('/products/edit/' . $row['id']) ?>"
                                            class="gk-btn-icon"
                                            title="Edit produk <?= esc($row['name']) ?>"
                                            aria-label="Edit produk <?= esc($row['name']) ?>"
                                        >
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <form
                                            action="<?= site_url('/products/delete/' . $row['id']) ?>"
                                            method="post"
                                            class="d-inline"
                                            data-gk-confirm
                                            data-gk-confirm-title="Hapus Produk"
                                            data-gk-confirm-message="Produk &ldquo;<?= esc($row['name']) ?>&rdquo; (<?= esc($row['code']) ?>) akan dihapus dari daftar aktif. Lanjutkan?"
                                            data-gk-confirm-btn="Ya, Hapus"
                                        >
                                            <?= csrf_field() ?>
                                            <button
                                                type="submit"
                                                class="gk-btn-icon is-danger"
                                                title="Hapus produk <?= esc($row['name']) ?>"
                                                aria-label="Hapus produk <?= esc($row['name']) ?>"
                                            >
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= view('layouts/partials/pagination_footer', [
            'pager'        => $pager,
            'currentCount' => count($products),
            'entityLabel'  => 'produk',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-box-seam',
            'emptyTitle'       => $hasFilter ? 'Produk tidak ditemukan' : 'Belum ada data produk',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada produk yang cocok dengan kata kunci atau filter yang dipilih.'
                : 'Mulai tambahkan produk beserta kategori, satuan, dan batas stok minimum.',
            'emptyActionUrl'   => $hasFilter ? site_url('/products') : (is_admin() ? site_url('/products/new') : null),
            'emptyActionLabel' => $hasFilter ? 'Reset Filter' : (is_admin() ? 'Tambah Produk' : null),
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-plus-lg',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="gk-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <form method="get" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <input
                type="text"
                name="search"
                class="form-control gk-input"
                placeholder="Cari kode SKU atau nama barang..."
                aria-label="Cari kode SKU atau nama barang"
                value="<?= esc($search) ?>"
                style="max-width: 260px;"
            >

            <select name="category" class="form-select gk-input" aria-label="Filter kategori" style="max-width: 190px;">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($category_filter == $cat['id']) ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="stock_status" class="form-select gk-input" aria-label="Filter status stok" style="max-width: 175px;">
                <option value="">Semua Status Stok</option>
                <option value="normal" <?= (($stock_filter ?? '') === 'normal') ? 'selected' : '' ?>>Stok Normal</option>
                <option value="low" <?= (($stock_filter ?? '') === 'low') ? 'selected' : '' ?>>Stok Menipis</option>
                <option value="out" <?= (($stock_filter ?? '') === 'out') ? 'selected' : '' ?>>Stok Habis</option>
            </select>

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-funnel"></i>
                <span>Filter</span>
            </button>

            <?php if ($search || $category_filter || !empty($stock_filter)): ?>
                <a href="<?= site_url('/products') ?>" class="gk-btn gk-btn-subtle">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (is_admin()): ?>
            <a href="<?= site_url('/products/new') ?>" class="gk-btn gk-btn-primary">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Barang</span>
            </a>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table gk-table align-middle">
            <thead>
                <tr>
                    <th>Kode SKU</th>
                    <th>Nama Barang</th>
                    <th>Kategori / Satuan</th>
                    <th>Stok Saat Ini</th>
                    <th>Status</th>
                    <?php if (is_admin()): ?>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $row): ?>
                    <tr>
                        <td>
                            <span class="gk-pill gk-pill-neutral font-mono-code"><?= esc($row['code']) ?></span>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($row['name']) ?></div>
                            <?php if ((int) $row['stock'] <= 0): ?>
                                <span class="gk-pill gk-pill-danger mt-1">
                                    <i class="bi bi-x-circle"></i> Stok Habis
                                </span>
                            <?php elseif ((int) $row['stock'] <= (int) $row['stock_minimum']): ?>
                                <span class="gk-pill gk-pill-warning mt-1">
                                    <i class="bi bi-exclamation-triangle"></i> Stok Menipis
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div><?= esc($row['category_name'] ?? '-') ?></div>
                            <div class="small text-secondary"><?= esc($row['unit_name'] ?? '-') ?></div>
                        </td>
                        <td class="tabular-nums">
                            <div class="fw-bold fs-6 <?= ((int) $row['stock'] <= (int) $row['stock_minimum']) ? 'text-danger' : '' ?>">
                                <?= number_format((int) $row['stock'], 0, ',', '.') ?>
                            </div>
                            <div class="small text-secondary">Min: <?= number_format((int) $row['stock_minimum'], 0, ',', '.') ?></div>
                        </td>
                        <td>
                            <?php if ($row['is_active']): ?>
                                <span class="gk-pill gk-pill-success">Aktif</span>
                            <?php else: ?>
                                <span class="gk-pill gk-pill-danger">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <?php if (is_admin()): ?>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a
                                        href="<?= site_url('/products/edit/' . $row['id']) ?>"
                                        class="gk-btn gk-btn-subtle gk-btn-icon"
                                        aria-label="Edit <?= esc($row['name']) ?>"
                                        title="Edit <?= esc($row['name']) ?>"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="gk-btn gk-btn-danger-subtle gk-btn-icon"
                                        data-gk-delete
                                        data-delete-url="<?= site_url('/products/delete/' . $row['id']) ?>"
                                        data-delete-name="<?= esc($row['name']) ?>"
                                        data-delete-hint="Barang yang sudah memiliki riwayat transaksi sebaiknya dinonaktifkan melalui menu Edit agar histori tetap terjaga."
                                        aria-label="Hapus <?= esc($row['name']) ?>"
                                        title="Hapus <?= esc($row['name']) ?>"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="<?= is_admin() ? 6 : 5 ?>" class="text-center py-5 text-secondary">
                            <div class="mb-2"><i class="bi bi-box-seam fs-3 text-muted"></i></div>
                            <div class="fw-semibold">Data barang tidak ditemukan</div>
                            <div class="small">Coba ubah kata kunci pencarian atau tambah barang baru.</div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
        <div class="small text-secondary tabular-nums">
            Menampilkan <?= count($products) ?> dari <?= number_format((int) $pager->getTotal(), 0, ',', '.') ?> barang
        </div>
        <div class="gk-pager">
            <?= $pager->links() ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

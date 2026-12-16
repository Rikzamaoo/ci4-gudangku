<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="gk-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <form method="get" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <input
                type="text"
                name="search"
                class="form-control gk-input"
                placeholder="Cari kode atau nama supplier..."
                aria-label="Cari kode atau nama supplier"
                value="<?= esc($search) ?>"
                style="max-width: 280px;"
            >
            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-search"></i>
                <span>Cari</span>
            </button>
            <?php if ($search): ?>
                <a href="<?= site_url('/suppliers') ?>" class="gk-btn gk-btn-subtle">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (is_admin()): ?>
            <a href="<?= site_url('/suppliers/new') ?>" class="gk-btn gk-btn-primary">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Supplier</span>
            </a>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table gk-table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Supplier</th>
                    <th>Kontak</th>
                    <th>Status</th>
                    <?php if (is_admin()): ?>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($suppliers as $row): ?>
                    <tr>
                        <td><span class="gk-pill gk-pill-neutral font-mono-code"><?= esc($row['code']) ?></span></td>
                        <td class="fw-semibold"><?= esc($row['name']) ?></td>
                        <td>
                            <div><?= esc($row['contact_name'] ?: '-') ?></div>
                            <?php if (!empty($row['phone'])): ?>
                                <div class="small text-secondary tabular-nums"><?= esc($row['phone']) ?></div>
                            <?php endif; ?>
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
                                        href="<?= site_url('/suppliers/edit/' . $row['id']) ?>"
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
                                        data-delete-url="<?= site_url('/suppliers/delete/' . $row['id']) ?>"
                                        data-delete-name="<?= esc($row['name']) ?>"
                                        data-delete-hint="Supplier yang sudah memiliki histori barang masuk sebaiknya dinonaktifkan."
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

                <?php if (empty($suppliers)): ?>
                    <tr>
                        <td colspan="<?= is_admin() ? 5 : 4 ?>" class="text-center py-5 text-secondary">
                            <div class="mb-2"><i class="bi bi-truck fs-3 text-muted"></i></div>
                            <div class="fw-semibold">Data supplier tidak ditemukan</div>
                            <div class="small">Tambahkan data supplier untuk mencatat transaksi barang masuk.</div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
        <div class="small text-secondary tabular-nums">
            Menampilkan <?= count($suppliers) ?> dari <?= number_format((int) $pager->getTotal(), 0, ',', '.') ?> supplier
        </div>
        <div class="gk-pager">
            <?= $pager->links() ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

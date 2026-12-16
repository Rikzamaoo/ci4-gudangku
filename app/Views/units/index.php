<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="gk-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <form method="get" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <input
                type="text"
                name="search"
                class="form-control gk-input flex-grow-1"
                placeholder="Cari kode atau nama satuan..."
                aria-label="Cari kode atau nama satuan"
                value="<?= esc($search ?? '') ?>"
                style="max-width: 280px; min-width: 200px;"
            >
            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-search"></i>
                <span>Cari</span>
            </button>
            <?php if (!empty($search)): ?>
                <a href="<?= site_url('/units') ?>" class="gk-btn gk-btn-subtle">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (is_admin()): ?>
            <a href="<?= site_url('/units/new') ?>" class="gk-btn gk-btn-primary">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Satuan</span>
            </a>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table gk-table align-middle">
            <thead>
                <tr>
                    <th scope="col">Kode</th>
                    <th scope="col">Nama Satuan</th>
                    <th scope="col">Status</th>
                    <?php if (is_admin()): ?>
                        <th scope="col" class="text-end" style="width: 120px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($units as $row): ?>
                    <tr>
                        <td><span class="gk-pill gk-pill-neutral font-mono-code"><?= esc($row['code']) ?></span></td>
                        <td class="fw-semibold"><?= esc($row['name']) ?></td>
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
                                        href="<?= site_url('/units/edit/' . $row['id']) ?>"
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
                                        data-delete-url="<?= site_url('/units/delete/' . $row['id']) ?>"
                                        data-delete-name="<?= esc($row['name']) ?>"
                                        data-delete-hint="Pastikan tidak ada barang aktif yang masih menggunakan satuan ini."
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

                <?php if (empty($units)): ?>
                    <tr>
                        <td colspan="<?= is_admin() ? 4 : 3 ?>" class="text-center py-5 text-secondary">
                            <div class="mb-2"><i class="bi bi-rulers fs-3 text-muted" aria-hidden="true"></i></div>
                            <?php if (!empty($search)): ?>
                                <div class="fw-semibold text-dark">Satuan tidak ditemukan</div>
                                <div class="small">Tidak ada satuan yang cocok dengan kata kunci "<?= esc($search) ?>".</div>
                                <a href="<?= site_url('/units') ?>" class="gk-btn gk-btn-subtle gk-btn-sm mt-3">Reset Pencarian</a>
                            <?php else: ?>
                                <div class="fw-semibold text-dark">Belum ada data satuan</div>
                                <?php if (is_admin()): ?>
                                    <div class="small">Tambahkan satuan ukur baru (mis. Pcs, Box, Kg) untuk digunakan pada data barang.</div>
                                    <a href="<?= site_url('/units/new') ?>" class="gk-btn gk-btn-primary gk-btn-sm mt-3">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Tambah Satuan</span>
                                    </a>
                                <?php else: ?>
                                    <div class="small">Data satuan ukur barang belum tersedia.</div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
        <div class="small text-secondary tabular-nums">
            Menampilkan <?= count($units) ?> dari <?= number_format((int) $pager->getTotal(), 0, ',', '.') ?> satuan
        </div>
        <div class="gk-pager">
            <?= $pager->links() ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

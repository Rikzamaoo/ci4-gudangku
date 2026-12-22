<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $hasFilter = ! empty($search); ?>

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/categories') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari kode atau nama kategori..."
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari kode atau nama kategori"
                >
            </div>

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>Cari</span>
            </button>

            <?php if ($hasFilter): ?>
                <a href="<?= site_url('/categories') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>

        <?php if (is_admin()): ?>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('/categories/import') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-file-earmark-arrow-up" aria-hidden="true"></i>
                    <span>Import CSV</span>
                </a>
                <a href="<?= site_url('/categories/new') ?>" class="gk-btn gk-btn-primary">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Kategori</span>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (! empty($categories)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col" style="width: 140px;">Kode</th>
                        <th scope="col">Nama Kategori</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col" style="width: 120px;">Status</th>
                        <?php if (is_admin()): ?>
                            <th scope="col" class="text-end" style="width: 112px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $row): ?>
                        <tr>
                            <td>
                                <span class="gk-code-pill"><?= esc($row['code']) ?></span>
                            </td>
                            <td class="fw-semibold text-dark">
                                <?= esc($row['name']) ?>
                            </td>
                            <td class="text-secondary">
                                <?= ! empty($row['description']) ? esc($row['description']) : '<span class="text-muted">&mdash;</span>' ?>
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
                                            href="<?= site_url('/categories/edit/' . $row['id']) ?>"
                                            class="gk-btn-icon"
                                            title="Edit kategori <?= esc($row['name']) ?>"
                                            aria-label="Edit kategori <?= esc($row['name']) ?>"
                                        >
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <form
                                            action="<?= site_url('/categories/delete/' . $row['id']) ?>"
                                            method="post"
                                            class="d-inline"
                                            data-gk-confirm
                                            data-gk-confirm-title="Hapus Kategori"
                                            data-gk-confirm-message="Kategori &ldquo;<?= esc($row['name']) ?>&rdquo; akan dihapus dari daftar aktif. Lanjutkan?"
                                            data-gk-confirm-btn="Ya, Hapus"
                                        >
                                            <?= csrf_field() ?>
                                            <button
                                                type="submit"
                                                class="gk-btn-icon is-danger"
                                                title="Hapus kategori <?= esc($row['name']) ?>"
                                                aria-label="Hapus kategori <?= esc($row['name']) ?>"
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
            'currentCount' => count($categories),
            'entityLabel'  => 'kategori',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-tags',
            'emptyTitle'       => $hasFilter ? 'Kategori tidak ditemukan' : 'Belum ada data kategori',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada kategori yang cocok dengan pencarian Anda.'
                : 'Buat kategori barang terlebih dahulu agar data produk lebih terstruktur.',
            'emptyActionUrl'   => $hasFilter ? site_url('/categories') : (is_admin() ? site_url('/categories/new') : null),
            'emptyActionLabel' => $hasFilter ? 'Reset Pencarian' : (is_admin() ? 'Tambah Kategori' : null),
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-plus-lg',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

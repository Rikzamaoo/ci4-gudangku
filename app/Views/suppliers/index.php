<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $hasFilter = ! empty($search); ?>

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/suppliers') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari kode, nama supplier, atau PIC..."
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari kode, nama supplier, atau PIC"
                >
            </div>

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>Cari</span>
            </button>

            <?php if ($hasFilter): ?>
                <a href="<?= site_url('/suppliers') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>

        <?php if (is_admin()): ?>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('/suppliers/import') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-file-earmark-arrow-up" aria-hidden="true"></i>
                    <span>Import CSV</span>
                </a>
                <a href="<?= site_url('/suppliers/new') ?>" class="gk-btn gk-btn-primary">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Supplier</span>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (! empty($suppliers)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col" style="width: 140px;">Kode</th>
                        <th scope="col">Nama Supplier</th>
                        <th scope="col">Kontak PIC</th>
                        <th scope="col">Alamat</th>
                        <th scope="col" style="width: 120px;">Status</th>
                        <?php if (is_admin()): ?>
                            <th scope="col" class="text-end" style="width: 112px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($suppliers as $row): ?>
                        <tr>
                            <td>
                                <span class="gk-code-pill"><?= esc($row['code']) ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= esc($row['name']) ?></div>
                                <?php if (! empty($row['email'])): ?>
                                    <div class="text-muted small"><?= esc($row['email']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-medium"><?= ! empty($row['contact_name']) ? esc($row['contact_name']) : '<span class="text-muted">&mdash;</span>' ?></div>
                                <?php if (! empty($row['phone'])): ?>
                                    <div class="text-muted small tabular-nums"><?= esc($row['phone']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary">
                                <?php if (! empty($row['address'])): ?>
                                    <span class="d-inline-block text-truncate" style="max-width: 240px;">
                                        <?= esc($row['address']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">&mdash;</span>
                                <?php endif; ?>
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
                                            href="<?= site_url('/suppliers/edit/' . $row['id']) ?>"
                                            class="gk-btn-icon"
                                            title="Edit supplier <?= esc($row['name']) ?>"
                                            aria-label="Edit supplier <?= esc($row['name']) ?>"
                                        >
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <form
                                            action="<?= site_url('/suppliers/delete/' . $row['id']) ?>"
                                            method="post"
                                            class="d-inline"
                                            data-gk-confirm
                                            data-gk-confirm-title="Hapus Supplier"
                                            data-gk-confirm-message="Supplier &ldquo;<?= esc($row['name']) ?>&rdquo; (<?= esc($row['code']) ?>) akan dihapus dari daftar aktif. Lanjutkan?"
                                            data-gk-confirm-btn="Ya, Hapus"
                                        >
                                            <?= csrf_field() ?>
                                            <button
                                                type="submit"
                                                class="gk-btn-icon is-danger"
                                                title="Hapus supplier <?= esc($row['name']) ?>"
                                                aria-label="Hapus supplier <?= esc($row['name']) ?>"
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
            'currentCount' => count($suppliers),
            'entityLabel'  => 'supplier',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-truck',
            'emptyTitle'       => $hasFilter ? 'Supplier tidak ditemukan' : 'Belum ada data supplier',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada supplier yang cocok dengan pencarian Anda.'
                : 'Tambahkan data pemasok agar pencatatan transaksi barang masuk lebih cepat.',
            'emptyActionUrl'   => $hasFilter ? site_url('/suppliers') : (is_admin() ? site_url('/suppliers/new') : null),
            'emptyActionLabel' => $hasFilter ? 'Reset Pencarian' : (is_admin() ? 'Tambah Supplier' : null),
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-plus-lg',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

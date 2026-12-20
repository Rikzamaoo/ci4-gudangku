<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $hasFilter = ! empty($search); ?>

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/units') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari kode atau nama satuan..."
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari kode atau nama satuan"
                >
            </div>

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>Cari</span>
            </button>

            <?php if ($hasFilter): ?>
                <a href="<?= site_url('/units') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>

        <?php if (is_admin()): ?>
            <a href="<?= site_url('/units/new') ?>" class="gk-btn gk-btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Satuan</span>
            </a>
        <?php endif; ?>
    </div>

    <?php if (! empty($units)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col" style="width: 150px;">Kode</th>
                        <th scope="col">Nama Satuan</th>
                        <th scope="col" style="width: 130px;">Status</th>
                        <?php if (is_admin()): ?>
                            <th scope="col" class="text-end" style="width: 112px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($units as $row): ?>
                        <tr>
                            <td>
                                <span class="gk-code-pill"><?= esc($row['code']) ?></span>
                            </td>
                            <td class="fw-semibold text-dark">
                                <?= esc($row['name']) ?>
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
                                            href="<?= site_url('/units/edit/' . $row['id']) ?>"
                                            class="gk-btn-icon"
                                            title="Edit satuan <?= esc($row['name']) ?>"
                                            aria-label="Edit satuan <?= esc($row['name']) ?>"
                                        >
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <form
                                            action="<?= site_url('/units/delete/' . $row['id']) ?>"
                                            method="post"
                                            class="d-inline"
                                            data-gk-confirm
                                            data-gk-confirm-title="Hapus Satuan"
                                            data-gk-confirm-message="Satuan &ldquo;<?= esc($row['name']) ?>&rdquo; (<?= esc($row['code']) ?>) akan dihapus dari daftar aktif. Lanjutkan?"
                                            data-gk-confirm-btn="Ya, Hapus"
                                        >
                                            <?= csrf_field() ?>
                                            <button
                                                type="submit"
                                                class="gk-btn-icon is-danger"
                                                title="Hapus satuan <?= esc($row['name']) ?>"
                                                aria-label="Hapus satuan <?= esc($row['name']) ?>"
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
            'currentCount' => count($units),
            'entityLabel'  => 'satuan',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-rulers',
            'emptyTitle'       => $hasFilter ? 'Satuan tidak ditemukan' : 'Belum ada data satuan',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada satuan yang cocok dengan pencarian Anda.'
                : 'Tambahkan satuan barang (seperti PCS, BOX, KG) sebelum mendaftarkan produk.',
            'emptyActionUrl'   => $hasFilter ? site_url('/units') : (is_admin() ? site_url('/units/new') : null),
            'emptyActionLabel' => $hasFilter ? 'Reset Pencarian' : (is_admin() ? 'Tambah Satuan' : null),
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-plus-lg',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $hasFilter    = ! empty($search) || ! empty($role_filter) || ($status_filter !== null && $status_filter !== '');
    $roleFilter   = $role_filter ?? '';
    $statusFilter = $status_filter ?? '';
?>

<div class="gk-card">
    <div class="gk-table-toolbar">
        <form method="get" action="<?= site_url('/users') ?>" class="gk-table-filters">
            <div class="gk-input-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="text"
                    name="search"
                    class="form-control gk-input"
                    placeholder="Cari nama, username, atau email..."
                    value="<?= esc($search ?? '') ?>"
                    aria-label="Cari nama, username, atau email"
                >
            </div>

            <select name="role" class="gk-filter-select" style="min-height: 44px;" aria-label="Filter role pengguna">
                <option value="">Semua Role</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= esc($r['name']) ?>" <?= ($roleFilter === $r['name']) ? 'selected' : '' ?>>
                        <?= esc(ucfirst((string) $r['name'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="gk-filter-select" style="min-height: 44px;" aria-label="Filter status akun">
                <option value="">Semua Status</option>
                <option value="1" <?= ($statusFilter === '1') ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= ($statusFilter === '0') ? 'selected' : '' ?>>Nonaktif</option>
            </select>

            <button type="submit" class="gk-btn gk-btn-subtle">
                <i class="bi bi-funnel" aria-hidden="true"></i>
                <span>Filter</span>
            </button>

            <?php if ($hasFilter): ?>
                <a href="<?= site_url('/users') ?>" class="gk-btn gk-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            <?php endif; ?>
        </form>

        <a href="<?= site_url('/users/new') ?>" class="gk-btn gk-btn-primary">
            <i class="bi bi-person-plus" aria-hidden="true"></i>
            <span>Tambah User</span>
        </a>
    </div>

    <?php if (! empty($users)): ?>
        <div class="table-responsive">
            <table class="table gk-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Pengguna</th>
                        <th scope="col">Username</th>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col">Login Terakhir</th>
                        <th scope="col" class="text-end" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $row): ?>
                        <?php
                            $isSelf       = (int) session()->get('user_id') === (int) $row['id'];
                            $isAdminRole  = ($row['role_name'] ?? '') === 'admin';
                            $isActive     = (int) ($row['is_active'] ?? 0) === 1;
                            $isLastAdmin  = $isAdminRole && $isActive && ((int) ($admin_count ?? 0) <= 1);
                            $initials     = strtoupper(substr(trim((string) $row['name']), 0, 2));
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="gk-avatar"><?= esc($initials) ?></span>
                                    <div>
                                        <div class="fw-semibold text-dark">
                                            <?= esc($row['name']) ?>
                                            <?php if ($isSelf): ?>
                                                <span class="gk-pill gk-pill-primary ms-1">Anda</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted small"><?= esc($row['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="gk-code-pill">@<?= esc($row['username']) ?></span>
                            </td>
                            <td>
                                <?php if ($isAdminRole): ?>
                                    <span class="gk-pill gk-pill-primary">
                                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                                        Admin
                                    </span>
                                <?php else: ?>
                                    <span class="gk-pill gk-pill-neutral">
                                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                                        Petugas Gudang
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isActive): ?>
                                    <span class="gk-pill gk-pill-success">
                                        <span class="gk-pill-dot" aria-hidden="true"></span>
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="gk-pill gk-pill-danger">
                                        <span class="gk-pill-dot" aria-hidden="true"></span>
                                        Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary small tabular-nums">
                                <?= ! empty($row['last_login_at']) ? date('d/m/Y H:i', strtotime((string) $row['last_login_at'])) : '<span class="text-muted">Belum pernah</span>' ?>
                            </td>
                            <td class="text-end">
                                <div class="gk-table-actions">
                                    <a
                                        href="<?= site_url('/users/show/' . $row['id']) ?>"
                                        class="gk-btn-icon"
                                        title="Lihat detail <?= esc($row['name']) ?>"
                                        aria-label="Lihat detail <?= esc($row['name']) ?>"
                                    >
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    <a
                                        href="<?= site_url('/users/edit/' . $row['id']) ?>"
                                        class="gk-btn-icon"
                                        title="Edit <?= esc($row['name']) ?>"
                                        aria-label="Edit <?= esc($row['name']) ?>"
                                    >
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>

                                    <?php if (! $isLastAdmin && ! $isSelf): ?>
                                        <form
                                            action="<?= site_url('/users/toggle-status/' . $row['id']) ?>"
                                            method="post"
                                            class="d-inline"
                                            data-gk-confirm
                                            data-gk-confirm-title="<?= $isActive ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>"
                                            data-gk-confirm-message="Apakah Anda yakin ingin <?= $isActive ? 'menonaktifkan' : 'mengaktifkan' ?> akun &ldquo;<?= esc($row['name']) ?>&rdquo;?"
                                            data-gk-confirm-btn="<?= $isActive ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' ?>"
                                        >
                                            <?= csrf_field() ?>
                                            <button
                                                type="submit"
                                                class="gk-btn-icon <?= $isActive ? 'is-danger' : '' ?>"
                                                title="<?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?> akun <?= esc($row['name']) ?>"
                                                aria-label="<?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?> akun <?= esc($row['name']) ?>"
                                            >
                                                <i class="bi <?= $isActive ? 'bi-person-slash' : 'bi-person-check' ?>" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= view('layouts/partials/pagination_footer', [
            'pager'        => $pager,
            'currentCount' => count($users),
            'entityLabel'  => 'pengguna',
        ]) ?>
    <?php else: ?>
        <?= view('layouts/partials/empty_state', [
            'emptyIcon'        => $hasFilter ? 'bi-search' : 'bi-people',
            'emptyTitle'       => $hasFilter ? 'Pengguna tidak ditemukan' : 'Belum ada data pengguna',
            'emptyDesc'        => $hasFilter
                ? 'Tidak ada pengguna yang cocok dengan pencarian atau filter yang dipilih.'
                : 'Tambahkan akun Admin atau Petugas Gudang untuk mulai mengelola akses sistem.',
            'emptyActionUrl'   => $hasFilter ? site_url('/users') : site_url('/users/new'),
            'emptyActionLabel' => $hasFilter ? 'Reset Filter' : 'Tambah User',
            'emptyActionIcon'  => $hasFilter ? 'bi-arrow-counterclockwise' : 'bi-person-plus',
        ], ['saveData' => false]) ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

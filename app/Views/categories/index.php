<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Kategori</h4>
    <?php if (is_admin()): ?>
        <a href="<?= site_url('/categories/new') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="get" class="mb-3 d-flex gap-2" style="max-width: 400px;">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kode atau nama..." value="<?= esc($search) ?>">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
            <?php if($search): ?><a href="<?= site_url('/categories') ?>" class="btn btn-outline-secondary btn-sm">Reset</a><?php endif; ?>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <?php if (is_admin()): ?><th width="150">Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $row): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= esc($row['code']) ?></span></td>
                        <td><?= esc($row['name']) ?></td>
                        <td><?= esc($row['description'] ?? '-') ?></td>
                        <td>
                            <?php if ($row['is_active']): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <?php if (is_admin()): ?>
                        <td>
                            <a href="<?= site_url('/categories/edit/'.$row['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="<?= site_url('/categories/delete/'.$row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?= $pager->links() ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Produk</h4>
    <?php if (is_admin()): ?>
        <a href="<?= site_url('/products/new') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="get" class="mb-3 d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kode atau nama..." value="<?= esc($search) ?>" style="max-width: 250px;">
            
            <select name="category" class="form-select form-select-sm" style="max-width: 200px;">
                <option value="">Semua Kategori</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($category_filter == $cat['id']) ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if($search || $category_filter): ?>
                <a href="<?= site_url('/products') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori / Satuan</th>
                        <th>Stok Saat Ini</th>
                        <th>Status</th>
                        <?php if (is_admin()): ?><th width="150">Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $row): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= esc($row['code']) ?></span></td>
                        <td>
                            <?= esc($row['name']) ?>
                            <?php if($row['stock'] <= $row['stock_minimum'] && $row['stock'] > 0): ?>
                                <br><small class="text-warning"><i class="bi bi-exclamation-triangle"></i> Stok Menipis</small>
                            <?php elseif($row['stock'] == 0): ?>
                                <br><small class="text-danger"><i class="bi bi-x-circle"></i> Stok Habis</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= esc($row['category_name'] ?? '-') ?> <br>
                            <small class="text-muted">(<?= esc($row['unit_name'] ?? '-') ?>)</small>
                        </td>
                        <td>
                            <strong class="fs-5 <?= ($row['stock'] <= $row['stock_minimum']) ? 'text-danger' : 'text-dark' ?>"><?= (int)$row['stock'] ?></strong>
                            <br><small class="text-muted">Min: <?= (int)$row['stock_minimum'] ?></small>
                        </td>
                        <td>
                            <?php if ($row['is_active']): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <?php if (is_admin()): ?>
                        <td>
                            <a href="<?= site_url('/products/edit/'.$row['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="<?= site_url('/products/delete/'.$row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($products)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?= $pager->links() ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
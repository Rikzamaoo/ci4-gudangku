<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h4 class="mb-3">Dashboard</h4>
<p class="text-muted small mb-4">Ringkasan operasional gudang.</p>

<div class="row g-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Produk</div>
                <div class="fs-3 fw-bold"><?= (int)$totalProduk ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Kategori</div>
                <div class="fs-3 fw-bold"><?= (int)$totalKat ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Supplier</div>
                <div class="fs-3 fw-bold"><?= (int)$totalSup ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Transaksi Masuk</div>
                <div class="fs-3 fw-bold text-success"><?= (int)$totalMasuk ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Transaksi Keluar</div>
                <div class="fs-3 fw-bold text-danger"><?= (int)$totalKeluar ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Selamat datang</div>
                <div class="fs-5 fw-semibold"><?= esc(session()->get('name')) ?></div>
                <div class="small text-muted">Role: <?= esc(session()->get('role')) ?></div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
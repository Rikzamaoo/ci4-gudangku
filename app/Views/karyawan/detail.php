
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">Detail Data Karyawan</h5>
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>Nama:</strong> <?= esc($karyawan['nama']) ?></li>
            <li class="list-group-item"><strong>Tempat Lahir:</strong> <?= esc($karyawan['tmp_lahir']) ?></li>
            <li class="list-group-item"><strong>Tanggal Lahir:</strong> <?= esc($karyawan['tgl_lahir']) ?></li>
            <li class="list-group-item"><strong>Alamat:</strong> <?= esc($karyawan['alamat']) ?></li>
            <li class="list-group-item"><strong>Nomor HP:</strong> <?= esc($karyawan['no_hp']) ?></li>
        </ul>
        <a href="<?= base_url('karyawan') ?>" class="btn btn-secondary">Kembali</a>
    </div>
</div>
<?= $this->endSection() ?>


<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row mb-3">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <h3>Data Karyawan (CodeIgniter 4)</h3>
        <a href="<?= base_url('karyawan/create') ?>" class="btn btn-success">+ Tambah Karyawan</a>
    </div>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('karyawan') ?>" method="GET" class="mb-3">
    <div class="form-row">
        <div class="col-md-5 mb-2">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari nama atau alamat..." value="<?= esc($search) ?>">
        </div>
        <div class="col-md-4 mb-2">
            <select name="tmp_lahir" class="form-control">
                <option value="">-- Semua Tempat Lahir --</option>
                <?php foreach ($list_kota as $kota) : ?>
                    <option value="<?= esc($kota['tmp_lahir']) ?>"
                        <?= ($tmp_lahir == $kota['tmp_lahir']) ? 'selected' : '' ?>>
                        <?= esc($kota['tmp_lahir']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 mb-2">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="<?= base_url('karyawan') ?>" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th width="230px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($karyawan)) : ?>
            <tr>
                <td colspan="7" class="text-center">Data karyawan belum tersedia.</td>
            </tr>
        <?php else : ?>
            <?php foreach ($karyawan as $row) : ?>
                <tr>
                    <td><?= $nomor++ ?></td>
                    <td><?= esc($row['nama']) ?></td>
                    <td><?= esc($row['tmp_lahir']) ?></td>
                    <td><?= esc($row['tgl_lahir']) ?></td>
                    <td><?= esc($row['alamat']) ?></td>
                    <td><?= esc($row['no_hp']) ?></td>
                    <td>
                        <a href="<?= base_url('karyawan/detail/' . $row['id']) ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="<?= base_url('karyawan/edit/' . $row['id']) ?>" class="btn btn-primary btn-sm">Edit</a>
                        <form action="<?= base_url('karyawan/delete/' . $row['id']) ?>"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div>
    <?= $pager->links() ?>
</div>
<?= $this->endSection() ?>

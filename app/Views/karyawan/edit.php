
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Edit Data Karyawan</h5>
    </div>
    <div class="card-body">
        <?php if (validation_errors()) : ?>
            <div class="alert alert-danger">
                <?= validation_list_errors() ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('karyawan/update/' . $karyawan['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Nama Karyawan</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= old('nama', $karyawan['nama']) ?>">
            </div>
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tmp_lahir" class="form-control"
                       value="<?= old('tmp_lahir', $karyawan['tmp_lahir']) ?>">
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control"
                       value="<?= old('tgl_lahir', $karyawan['tgl_lahir']) ?>">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= old('alamat', $karyawan['alamat']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="no_hp" class="form-control"
                       value="<?= old('no_hp', $karyawan['no_hp']) ?>">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('karyawan') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

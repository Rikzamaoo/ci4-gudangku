<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="text-center py-5">
    <i class="bi bi-tools display-1 text-secondary"></i>
    <h4 class="mt-3">Modul ini akan segera hadir</h4>
    <p class="text-muted">Sedang dikembangkan pada iterasi berikutnya.</p>
    <a href="<?= site_url('/dashboard') ?>" class="btn btn-primary">Kembali ke Dashboard</a>
</div>
<?= $this->endSection() ?>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="gk-card text-center py-5 mx-auto" style="max-width: 520px;">
    <div class="gk-kpi-icon mx-auto mb-3" style="width: 56px; height: 56px; background: var(--gk-primary-soft); color: var(--gk-primary); font-size: 1.5rem; border-radius: 16px;">
        <i class="bi bi-tools"></i>
    </div>
    <h2 class="h5 fw-bold mb-2">Modul Sedang Disiapkan</h2>
    <p class="small text-secondary mb-4">
        Halaman ini akan diaktifkan pada iterasi pengembangan berikutnya sesuai roadmap Gudangku.
    </p>
    <a href="<?= site_url('/dashboard') ?>" class="gk-btn gk-btn-primary">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Dashboard</span>
    </a>
</div>

<?= $this->endSection() ?>

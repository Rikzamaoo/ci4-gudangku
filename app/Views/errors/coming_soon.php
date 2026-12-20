<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $meta     = $moduleMeta ?? [];
    $icon     = $meta['icon'] ?? 'bi-tools';
    $badge    = $meta['badge'] ?? 'Dalam Pengembangan';
    $modTitle = $meta['title'] ?? 'Modul Sedang Disiapkan';
    $desc     = $meta['description'] ?? 'Halaman ini akan diaktifkan pada iterasi pengembangan berikutnya sesuai roadmap Gudangku.';
    $features = $meta['features'] ?? [];
    $relUrl   = $meta['relatedUrl'] ?? site_url('/dashboard');
    $relLabel = $meta['relatedLabel'] ?? 'Kembali ke Dashboard';
?>

<div class="gk-card mx-auto" style="max-width: 680px;">
    <div class="d-flex align-items-start gap-3 mb-3 flex-wrap">
        <span class="gk-kpi-icon flex-shrink-0" style="width: 52px; height: 52px; background: var(--gk-primary-soft); color: var(--gk-primary); font-size: 1.35rem; border-radius: 14px;" aria-hidden="true">
            <i class="bi <?= esc($icon) ?>"></i>
        </span>
        <div class="flex-grow-1">
            <span class="gk-pill gk-pill-primary mb-2"><?= esc($badge) ?></span>
            <h2 class="h5 fw-bold mb-1"><?= esc($modTitle) ?></h2>
            <p class="small text-secondary mb-0"><?= esc($desc) ?></p>
        </div>
    </div>

    <?php if (! empty($features)): ?>
        <div class="p-3 rounded-3 mb-4" style="background: var(--gk-surface-subtle); border: 1px solid var(--gk-border-subtle);">
            <div class="gk-form-section-title mb-2">Cakupan Fitur yang Direncanakan</div>
            <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small text-secondary">
                <?php foreach ($features as $feat): ?>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check2-circle mt-1 flex-shrink-0" style="color: var(--gk-primary);" aria-hidden="true"></i>
                        <span><?= esc($feat) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top" style="border-color: var(--gk-border-subtle) !important;">
        <a href="<?= site_url('/dashboard') ?>" class="gk-btn gk-btn-outline gk-btn-sm">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Dashboard</span>
        </a>
        <?php if ($relUrl !== site_url('/dashboard')): ?>
            <a href="<?= esc($relUrl) ?>" class="gk-btn gk-btn-primary gk-btn-sm">
                <span><?= esc($relLabel) ?></span>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

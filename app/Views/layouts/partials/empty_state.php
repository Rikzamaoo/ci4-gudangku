<?php
/**
 * Reusable Empty State Partial
 * Uses $empty* variable names to avoid colliding with page-level $title/$subtitle in CI4 ViewRenderer.
 */
$emptyIcon        = $emptyIcon ?? 'bi-inbox';
$emptyTitle       = $emptyTitle ?? 'Data belum tersedia';
$emptyDesc        = $emptyDesc ?? 'Belum ada data yang dapat ditampilkan.';
$emptyActionUrl   = $emptyActionUrl ?? null;
$emptyActionLabel = $emptyActionLabel ?? null;
$emptyActionIcon  = $emptyActionIcon ?? 'bi-plus-lg';
?>
<div class="gk-empty-state">
    <div class="gk-empty-icon" aria-hidden="true">
        <i class="bi <?= esc($emptyIcon) ?>"></i>
    </div>
    <div class="gk-empty-title"><?= esc($emptyTitle) ?></div>
    <p class="gk-empty-desc"><?= esc($emptyDesc) ?></p>
    <?php if (! empty($emptyActionUrl) && ! empty($emptyActionLabel)): ?>
        <a href="<?= esc($emptyActionUrl) ?>" class="gk-btn gk-btn-primary gk-btn-sm">
            <i class="bi <?= esc($emptyActionIcon) ?>" aria-hidden="true"></i>
            <span><?= esc($emptyActionLabel) ?></span>
        </a>
    <?php endif; ?>
</div>

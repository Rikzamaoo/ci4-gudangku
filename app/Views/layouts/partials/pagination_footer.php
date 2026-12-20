<?php
/**
 * Reusable Table Pagination Footer
 *
 * @var object      $pager
 * @var int         $currentCount
 * @var string|null $entityLabel
 */
$info        = gk_pagination_info($pager ?? null, $currentCount ?? 0);
$entityLabel = $entityLabel ?? 'data';
?>
<?php if ($info['total'] > 0): ?>
<div class="gk-table-footer">
    <div class="gk-pagination-info tabular-nums">
        Menampilkan <strong><?= number_format($info['from'], 0, ',', '.') ?>&ndash;<?= number_format($info['to'], 0, ',', '.') ?></strong>
        dari <strong><?= number_format($info['total'], 0, ',', '.') ?></strong> <?= esc($entityLabel) ?>
    </div>
    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div>
            <?= $pager->links('default', 'gudangku') ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

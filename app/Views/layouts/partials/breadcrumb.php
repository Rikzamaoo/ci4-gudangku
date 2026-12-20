<?php if (! empty($breadcrumbs) && is_array($breadcrumbs)): ?>
<nav class="gk-breadcrumb mb-3" aria-label="Breadcrumb">
    <ol class="breadcrumb mb-0">
        <?php foreach ($breadcrumbs as $index => $crumb): ?>
            <?php $isLast = ($index === array_key_last($breadcrumbs)); ?>
            <?php if ($isLast || empty($crumb['url'])): ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= esc($crumb['label']) ?>
                </li>
            <?php else: ?>
                <li class="breadcrumb-item">
                    <a href="<?= esc($crumb['url']) ?>"><?= esc($crumb['label']) ?></a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ol>
</nav>
<?php endif; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($report['title']) ?></title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #141824; }
        .doc-header { border-bottom: 2px solid #3B4DF0; padding-bottom: 8px; margin-bottom: 12px; }
        .doc-title { font-size: 15px; font-weight: bold; margin: 0 0 4px; color: #141824; }
        .doc-meta { font-size: 9px; color: #475066; }
        .summary-box { background: #F5F7FB; border: 1px solid #E6E9F2; padding: 8px 10px; margin-bottom: 12px; }
        .summary-item { display: inline-block; margin-right: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #3B4DF0; color: #FFFFFF; font-size: 9px; text-align: left; padding: 6px 7px; border: 1px solid #2E3ED9; }
        td { padding: 5px 7px; border: 1px solid #E6E9F2; vertical-align: top; }
        tr:nth-child(even) td { background: #FAFBFD; }
    </style>
</head>
<body>
    <div class="doc-header">
        <div class="doc-title">GUDANGKU WMS &mdash; <?= esc(strtoupper((string) $report['title'])) ?></div>
        <div class="doc-meta">
            Periode: <?= esc($periodLabel) ?> &nbsp;|&nbsp;
            Dicetak oleh: <?= esc($generatedBy) ?> &nbsp;|&nbsp;
            Tanggal: <?= date('d/m/Y H:i') ?>
        </div>
    </div>

    <?php if (! empty($report['summary'])): ?>
        <div class="summary-box">
            <?php foreach ($report['summary'] as $label => $val): ?>
                <span class="summary-item">
                    <strong><?= esc($label) ?>:</strong>
                    <?= is_int($val) ? number_format($val, 0, ',', '.') : esc((string) $val) ?>
                </span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <?php foreach ($report['columns'] as $col): ?>
                    <th><?= esc($col) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (! empty($report['rows'])): ?>
                <?php foreach ($report['rows'] as $row): ?>
                    <tr>
                        <?php foreach ($row as $cell): ?>
                            <td><?= esc((string) $cell) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= count($report['columns']) ?>" style="text-align: center; color: #60687C; padding: 14px;">
                        Tidak ada data yang sesuai dengan filter laporan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

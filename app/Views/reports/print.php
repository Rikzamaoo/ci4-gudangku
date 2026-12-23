<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($report['title']) ?> — Cetak | Gudangku WMS</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/gudangku-logo.svg') ?>?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/img/gudangku-favicon-32.png') ?>?v=2">
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>?v=2">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #141824;
            margin: 24px;
            font-size: 13px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #141824;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { color: #475066; font-size: 12px; }
        .actions { margin-bottom: 16px; }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #CFD5E3;
            background: #3B4DF0;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-outline { background: #fff; color: #141824; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #DCE1EE;
            padding: 7px 9px;
            text-align: left;
            font-variant-numeric: tabular-nums;
        }
        th {
            background: #F5F7FB;
            font-size: 12px;
            font-weight: 500;
        }
        .summary {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 16px;
            padding: 10px 14px;
            background: #F5F7FB;
            border-radius: 8px;
        }
        @media print {
            .actions { display: none; }
            body { margin: 8mm; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button type="button" class="btn" onclick="window.print()">Cetak Sekarang</button>
        <a href="javascript:window.close()" class="btn btn-outline">Tutup</a>
    </div>

    <div class="header">
        <div style="display: flex; align-items: center; gap: 12px;">
            <img src="<?= base_url('assets/img/gudangku-logo.svg') ?>" alt="Logo Gudangku" width="32" height="32" style="border-radius: 8px;">
            <div>
                <h1>Gudangku WMS — <?= esc($report['title']) ?></h1>
                <div class="meta">Periode: <?= esc($periodLabel) ?></div>
            </div>
        </div>
        <div class="meta" style="text-align: right;">
            <div>Dicetak oleh: <?= esc($generatedBy) ?></div>
            <div>Waktu cetak: <?= date('d/m/Y H:i') ?></div>
        </div>
    </div>

    <?php if (! empty($report['summary'])): ?>
        <div class="summary">
            <?php foreach ($report['summary'] as $label => $val): ?>
                <div>
                    <span class="meta"><?= esc($label) ?>:</span>
                    <strong><?= is_int($val) ? number_format($val, 0, ',', '.') : esc((string) $val) ?></strong>
                </div>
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
                    <td colspan="<?= count($report['columns']) ?>" style="text-align: center; color: #60687C; padding: 20px;">
                        Tidak ada data yang sesuai dengan filter laporan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

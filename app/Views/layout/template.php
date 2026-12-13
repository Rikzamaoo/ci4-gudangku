
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'CI4 CRUD - Pemrograman Web Lanjut') ?></title>
    <link rel="stylesheet"
href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        ul.pagination { display: flex; list-style: none; padding-left: 0; }
        ul.pagination li a {
            padding: 6px 12px;
            margin-right: 4px;
            border: 1px solid #dee2e6;
            color: #007bff;
            border-radius: 4px;
            text-decoration: none;
        }
        ul.pagination li.active a {
            background-color: #007bff;
            color: #fff;
            border-color: #007bff;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('karyawan') ?>">CI4 - Toko</a>
            <div class="collapse navbar-collapse show">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('karyawan') ?>">Data Karyawan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <?= $this->renderSection('content') ?>
    </div>

</body>
</html>

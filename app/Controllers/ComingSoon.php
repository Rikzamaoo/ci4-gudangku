<?php

namespace App\Controllers;

class ComingSoon extends BaseController
{
    public function index()
    {
        $segment = trim((string) uri_string(), '/');

        $modules = [
            'stock-in' => [
                'title'       => 'Barang Masuk',
                'subtitle'    => 'Pencatatan penerimaan barang dari supplier secara atomik',
                'icon'        => 'bi-box-arrow-in-down',
                'badge'       => 'Modul Transaksi',
                'description' => 'Modul pencatatan penerimaan barang multi-item dari supplier sedang disiapkan pada tahap pengembangan transaksi.',
                'features'    => [
                    'Penomoran transaksi otomatis & histori penerimaan barang',
                    'Input multi-item produk dengan pembaruan stok otomatis (InnoDB)',
                    'Detail transaksi masuk serta mekanisme pembatalan/reversal terkontrol',
                ],
                'relatedUrl'   => site_url('/suppliers'),
                'relatedLabel' => 'Lihat Data Supplier',
            ],
            'stock-out' => [
                'title'       => 'Barang Keluar',
                'subtitle'    => 'Pencatatan pengeluaran barang dengan validasi anti-stok-negatif',
                'icon'        => 'bi-box-arrow-up',
                'badge'       => 'Modul Transaksi',
                'description' => 'Modul pencatatan barang keluar multi-item sedang disiapkan untuk memastikan stok gudang tidak pernah bernilai negatif.',
                'features'    => [
                    'Validasi real-time ketersediaan stok sebelum posting transaksi',
                    'Pencatatan tujuan pengeluaran barang dan petugas pelaksana',
                    'Integrasi otomatis ke riwayat pergerakan stok gudang',
                ],
                'relatedUrl'   => site_url('/products'),
                'relatedLabel' => 'Lihat Data Produk',
            ],
            'stock' => [
                'title'       => 'Monitoring Stok',
                'subtitle'    => 'Pemantauan stok aktual terhadap batas minimum barang',
                'icon'        => 'bi-activity',
                'badge'       => 'Monitoring Gudang',
                'description' => 'Halaman pemantauan status stok khusus (Normal, Low Stock, Out of Stock) serta log pergerakan stok sedang disiapkan.',
                'features'    => [
                    'Filter cepat barang dengan status Low Stock dan Out of Stock',
                    'Penelusuran riwayat pergerakan stok masuk dan keluar per SKU',
                    'Saat ini ringkasan status stok sudah dapat dilihat melalui Dashboard & Data Produk',
                ],
                'relatedUrl'   => site_url('/products'),
                'relatedLabel' => 'Cek Stok di Data Produk',
            ],
            'reports' => [
                'title'       => 'Laporan Inventaris',
                'subtitle'    => 'Rekapitulasi stok, transaksi masuk/keluar, dan ekspor dokumen',
                'icon'        => 'bi-file-earmark-bar-graph',
                'badge'       => 'Pelaporan',
                'description' => 'Pusat laporan periodik untuk rekap stok dan transaksi gudang dengan dukungan cetak, PDF, dan Excel sedang disiapkan.',
                'features'    => [
                    'Filter laporan berdasarkan rentang tanggal, kategori, dan produk',
                    'Ringkasan nilai persediaan dan mutasi stok per periode',
                    'Ekspor laporan siap cetak untuk kebutuhan audit internal',
                ],
                'relatedUrl'   => site_url('/dashboard'),
                'relatedLabel' => 'Lihat Ringkasan Dashboard',
            ],
            'users' => [
                'title'       => 'Manajemen User',
                'subtitle'    => 'Pengelolaan akun pengguna, role akses, dan status aktif',
                'icon'        => 'bi-people',
                'badge'       => 'Khusus Admin',
                'description' => 'Halaman pengelolaan akun Admin dan Petugas Gudang sedang disiapkan untuk kontrol akses penuh dari antarmuka.',
                'features'    => [
                    'Tambah, ubah, aktif/nonaktifkan akun Admin dan Petugas Gudang',
                    'Reset password pengguna dengan proteksi keamanan akun Admin terakhir',
                    'Log waktu login terakhir tiap pengguna',
                ],
                'relatedUrl'   => site_url('/dashboard'),
                'relatedLabel' => 'Kembali ke Dashboard',
            ],
        ];

        $meta = $modules[$segment] ?? [
            'title'        => 'Modul Sedang Disiapkan',
            'subtitle'     => 'Fitur ini akan segera tersedia pada pembaruan berikutnya',
            'icon'         => 'bi-tools',
            'badge'        => 'Dalam Pengembangan',
            'description'  => 'Halaman ini akan diaktifkan pada iterasi pengembangan berikutnya sesuai roadmap Gudangku.',
            'features'     => [],
            'relatedUrl'   => site_url('/dashboard'),
            'relatedLabel' => 'Kembali ke Dashboard',
        ];

        return view('errors/coming_soon', [
            'title'       => $meta['title'],
            'subtitle'    => $meta['subtitle'],
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => $meta['title']],
            ],
            'moduleMeta'  => $meta,
        ]);
    }
}

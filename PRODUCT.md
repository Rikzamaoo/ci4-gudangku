# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Admin (Primary — Pengelola Penuh):** Mengelola master data (barang, kategori, satuan, supplier), akun pengguna & role, memantau stok, melihat laporan, serta meninjau riwayat/reversal transaksi.
- **Petugas Gudang (Primary — Operasional Harian):** Mencatat transaksi barang masuk dan barang keluar multi-item, memantau ketersediaan stok terkini dan stok minimum, melihat master data (read-only), serta mengakses laporan operasional sesuai izin.

## Product Purpose

Gudangku adalah sistem informasi manajemen gudang (Warehouse Management System) berbasis web untuk satu gudang yang menggantikan pencatatan manual/spreadsheet dengan alur inventaris digital yang terintegrasi.

Keberhasilan produk diukur dari:
- Seluruh master data (barang, kategori, satuan, supplier, pengguna) terkelola via CRUD sesuai role.
- Setiap transaksi barang masuk dan keluar memperbarui stok secara otomatis melalui transaksi database atomik (`InnoDB`).
- Sistem menolak transaksi barang keluar yang melebihi stok tersedia sehingga stok tidak pernah negatif.
- Setiap perubahan stok tercatat dalam riwayat pergerakan stok (`stock_movements`) yang transparan dan tidak dapat dihapus permanen.
- Laporan inventaris dapat difilter berdasarkan periode/kategori/barang serta diekspor ke PDF, Excel, dan cetak.

## Positioning

Dirancang khusus sebagai WMS internal satu-gudang yang ringan, cepat dijalankan secara lokal (Laragon/XAMPP + CodeIgniter 4 + MySQL), dengan integritas stok atomik (anti-stok-negatif dan audit trail melalui prosedur reversal) tanpa kompleksitas ERP multi-cabang.

## Operating Context

- **Lingkungan Operasi:** Aplikasi web internal berbahasa Indonesia yang dijalankan pada lingkungan lokal (`localhost`) melalui browser modern (Chrome, Firefox, Edge, Safari) di desktop kantor gudang maupun tablet/ponsel di lorong gudang.
- **Alur Kerja Inti:**
  1. Autentikasi berbasis session dengan pembatasan akses per role (`Admin` vs `Petugas Gudang`).
  2. Pengelolaan master data (kode SKU unik, kategori, satuan, supplier, foto barang, batas stok minimum).
  3. Pencatatan barang masuk (multi-item dari supplier) dan barang keluar (multi-item dengan validasi ketersediaan stok).
  4. Monitoring status stok (*Normal*, *Low Stock*, *Out of Stock*), penelusuran riwayat pergerakan stok, dan pelaporan periodik.

## Capabilities and Constraints

- **Arsitektur & Stack:** CodeIgniter 4 (MVC), PHP, MySQL (`InnoDB`), Bootstrap 5, Bootstrap Icons, Query Builder, Migrations & Seeders, Filters (`AuthFilter`, `RoleFilter`), CSRF protection, dan server-side validation.
- **Aturan Bisnis Wajib:**
  - `Stok Akhir = Stok Awal + Barang Masuk - Barang Keluar + Penyesuaian Stok`.
  - Transaksi yang sudah diposting tidak boleh diedit atau dihapus permanen; pembatalan hanya melalui mekanisme reversal dan pencatatan audit.
  - Barang yang memiliki riwayat transaksi tidak boleh dihapus permanen (hanya dinonaktifkan).
  - Admin terakhir tidak dapat dinonaktifkan atau dihapus.
- **Keputusan Ruang Lingkup v1.0 (Confirmed):**
  - **Stock Adjustment:** Ditunda ke versi berikutnya; v1.0 berfokus pada alur Barang Masuk dan Barang Keluar.
  - **Out of Scope v1.0:** Multi-warehouse, barcode/QR scanner, integrasi marketplace/ERP/akuntansi/payment gateway, aplikasi mobile native, notifikasi WhatsApp, dan sinkronisasi cloud.

## Brand Commitments

- **Nama Produk:** Gudangku (Gudangku WMS).
- **Bahasa Antarmuka:** Bahasa Indonesia yang lugas, operasional, dan konsisten di seluruh label, tombol, serta pesan validasi.
- **Referensi Dokumen & Aset yang Ada:** Spesifikasi lengkap pada `PRD_Gudangku_v1.0.md` dan panduan implementasi antarmuka pada `design.md`.

## Evidence on Hand

- `PRD_Gudangku_v1.0.md`: Dokumen PRD lengkap mencakup visi, role permission matrix, functional requirements (`FR-01` s.d. `FR-11`), business rules (`BR-01` s.d. `BR-09`), NFR, skema database 12 tabel, dan acceptance criteria.
- `app/Database/Migrations/` & `app/Database/Seeds/`: 12 tabel database termigrasi dengan seeder awal `RoleSeeder` (`admin`, `petugas`) dan `UserSeeder`.
- Data operasional nyata (produk, kategori, satuan, supplier, transaksi) belum diisi di database lokal; tidak boleh mengarang testimoni, klaim metrik eksternal, atau angka produksi palsu.

## Product Principles

1. **Integritas Data Tanpa Kompromi:** Setiap mutasi stok harus atomik, tervalidasi di server, anti-negatif, dan meninggalkan jejak audit.
2. **Kecepatan Operasional Gudang:** Alur input transaksi dan pemindaian tabel stok harus ringkas, cepat dimuat, dan bebas hambatan visual.
3. **Kejelasan Batas Hak Akses:** Pemisahan tegas antara kewenangan Admin dan Petugas Gudang baik di antarmuka maupun di rute server.
4. **Transparansi Pergerakan Stok:** Setiap unit yang masuk atau keluar harus selalu dapat ditelusuri hingga ke transaksi asal dan penggunanya.

## Accessibility & Inclusion

- **Dukungan Mobile & Tablet:** Antarmuka harus responsif dan nyaman digunakan petugas di lorong gudang pada layar tablet/ponsel (target sentuh minimal `44px`, tanpa horizontal scroll pada halaman).
- **Navigasi Keyboard Penuh:** Mendukung alur `Tab` / `Enter` yang cepat untuk input transaksi dan form dengan indikator fokus (`focus-visible`) yang jelas serta label yang terlihat pada setiap input.
- **Kontras Keterbacaan:** Memenuhi standar kontras WCAG AA untuk keterbacaan angka stok, status peringatan, dan pesan error validasi.

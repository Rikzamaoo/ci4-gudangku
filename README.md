# Gudangku — Warehouse Management System (WMS)

**Gudangku** adalah aplikasi web manajemen gudang (*Warehouse Management System*) berbasis **CodeIgniter 4 (MVC)** dan **MySQL (`InnoDB`)** untuk mengelola satu gudang secara terstruktur. Aplikasi ini menggantikan pencatatan manual atau spreadsheet dengan alur inventaris digital yang terintegrasi, aman, dan memiliki jejak audit lengkap.

---

## Daftar Isi

1. [Gambaran Umum Sistem](#gambaran-umum-sistem)
2. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3. [Peran Pengguna & Hak Akses](#peran-pengguna--hak-akses)
4. [Fitur-Fitur Utama Sistem](#fitur-fitur-utama-sistem)
5. [Arsitektur & Keamanan](#arsitektur--keamanan)
6. [Arsitektur & Keamanan](#arsitektur--keamanan)
7. [Alur Bisnis & Aturan Wajib](#alur-bisnis--aturan-wajib)
8. [Skema Database (13 Tabel)](#skema-database-13-tabel)
9. [Daftar Route Utama](#daftar-route-utama)
10. [Format Import CSV](#format-import-csv)
11. [Struktur Direktori Proyek](#struktur-direktori-proyek)
12. [Panduan Instalasi Lokal](#panduan-instalasi-lokal)
13. [Akun Demo (Development)](#akun-demo-development)
14. [Perintah CLI (Spark)](#perintah-cli-spark)
15. [Panduan & Alur Presentasi](#panduan--alur-presentasi)
16. [Troubleshooting Umum](#troubleshooting-umum)

---

## Gambaran Umum Sistem

Di banyak gudang skala kecil–menengah, pencatatan stok masih dilakukan secara manual sehingga rentan terjadi selisih stok, stok minus, duplikasi input, dan sulitnya menelusuri siapa yang mengubah data.

**Gudangku** menyelesaikan masalah tersebut dengan 4 prinsip utama:

- **Integritas Stok Atomik:** Setiap transaksi barang masuk, barang keluar, penyesuaian (*adjustment*), dan pembatalan (*reversal*) dijalankan di dalam transaksi database `InnoDB` dengan *row locking* (`FOR UPDATE`). Stok tidak pernah menjadi negatif.
- **Jejak Audit Lengkap:** Setiap perubahan stok selalu tercatat di tabel `stock_movements` (jenis pergerakan, jumlah, saldo akhir, referensi transaksi, petugas, dan waktu). Transaksi yang sudah diposting tidak bisa diedit atau dihapus permanen — pembatalan hanya melalui mekanisme **reversal**.
- **Pemisahan Hak Akses Tegas:** `Admin` memegang kontrol penuh (master data, pengguna, reversal, penyesuaian stok, import CSV), sedangkan `Petugas Gudang` berfokus pada operasional harian (melihat master data, mencatat transaksi masuk/keluar, memantau stok, dan melihat/mengekspor laporan).
- **Cepat & Nyaman Dipakai:** Antarmuka responsif berbahasa Indonesia dengan perpindahan halaman mulus (PJAX *zero-blink* + *sidebar glide*), pencarian cepat (`Ctrl+K`), dan siap cetak untuk bukti transaksi maupun laporan.

---

## Teknologi yang Digunakan

| Lapisan | Teknologi | Peran dalam Sistem |
|---|---|---|
| **Backend Framework** | CodeIgniter 4 (`v4.7.x`) | Arsitektur MVC, Routing, Filters, Validation, Query Builder, Migrations, Seeders, dan Spark CLI |
| **Bahasa Pemrograman** | PHP `>= 8.2` | Logika server dengan pengetikan eksplisit (`int`, `string`, `array`, `const` di `InventoryConstants`) |
| **Database** | MySQL / MariaDB (`InnoDB`) | Penyimpanan lokal dengan transaksi atomik, foreign key, dan soft delete |
| **Export Dokumen** | `dompdf/dompdf` `^3.1`, `phpoffice/phpspreadsheet` `^5.13` | Pembuatan laporan PDF (`.pdf`) dan Excel (`.xlsx`) |
| **Frontend & UI** | HTML5, CSS3, Vanilla JS, Bootstrap 5.3, Bootstrap Icons 1.11 | Desain responsif (*bento dashboard*), modal konfirmasi, `@media print`, dan interaksi PJAX |
| **Visualisasi Data** | Chart.js 4.4 | Grafik batang perbandingan barang masuk vs keluar & grafik radial status stok |
| **Tipografi** | Plus Jakarta Sans & JetBrains Mono | Keterbacaan tinggi, angka rata kolom (`tabular-nums`), dan kode SKU monospace |
| **Keamanan** | CSRF Filter, `AuthFilter`, `RoleFilter`, `password_hash`, `hash_equals` | Proteksi login, otorisasi per role, anti-CSRF, anti-double-submit (token idempotency), dan proteksi *CSV formula injection* |
| **Pengujian** | PHPUnit 10 | Pengujian fitur & kecocokan skema database (`tests/feature/`) |

---

## Peran Pengguna & Hak Akses

| Modul / Fitur | Admin | Petugas Gudang |
|---|:---:|:---:|
| Dashboard Inventaris (`/dashboard`) | Penuh | Lihat |
| Profil Pribadi (`/profile`) | Ubah profil sendiri | Ubah profil sendiri |
| Data Barang (`/products`, `/products/show/{id}`) | CRUD + Import CSV | Lihat |
| Kategori (`/categories`) | CRUD + Import CSV | Lihat |
| Satuan (`/units`) | CRUD | Lihat |
| Supplier (`/suppliers`) | CRUD + Import CSV | Lihat |
| Barang Masuk (`/stock-in`) | Lihat & Catat | Lihat & Catat |
| Barang Keluar (`/stock-out`) | Lihat & Catat | Lihat & Catat |
| Reversal Transaksi Masuk/Keluar | Ya | Tidak (`403`) |
| Monitoring Stok (`/stock`) | Lihat | Lihat |
| Riwayat Pergerakan Stok & Export CSV (`/stock/history`) | Lihat & Export | Lihat & Export |
| Penyesuaian Stok (`/stock/adjustments`) | Penuh | Tidak (`403`) |
| Laporan Inventaris (`/reports`, Print, PDF, Excel) | Lihat & Export | Lihat & Export |
| Manajemen User (`/users`) | CRUD, Toggle Aktif, Reset Password | Tidak (`403`) |

---

## Fitur-Fitur Utama Sistem

### 1. Autentikasi, Otorisasi & Profil
- **Login & Logout (`/login`, `/logout`):** Masuk menggunakan username atau email, regenerasi ID sesi saat login, serta pesan error validasi yang jelas.
- **Proteksi Rute:** `AuthFilter` mengarahkan tamu yang belum login ke `/login`; `RoleFilter` mengembalikan halaman `403` jika `Petugas` mencoba mengakses rute khusus `Admin`.
- **Profil Pribadi (`/profile`):** Setiap pengguna dapat memperbarui nama, email, dan password miliknya sendiri.
- **Tombol Demo Login (khusus environment development):** Mempercepat demo akun Admin dan Petugas saat presentasi.

### 2. Dashboard Inventaris (`/dashboard`)
- **4 Kartu KPI:** Total Stok Unit, Total Jenis Barang, Transaksi Barang Masuk, dan Transaksi Barang Keluar.
- **Grafik Pergerakan Transaksi:** Perbandingan barang masuk dan keluar 7 bulan / 3 bulan terakhir (Chart.js).
- **Grafik Statistik Status Stok:** Proporsi produk *Normal*, *Low Stock* (menipis), dan *Out of Stock* (habis).
- **Notifikasi Stok Kritis:** Titik indikator dan dropdown peringatan stok minimum pada topbar.
- **Pencarian Cepat (`Ctrl+K`):** Modal navigasi cepat ke semua modul.

### 3. Master Data & Import CSV Massal
- **Data Barang (`/products`):** CRUD lengkap, pencarian SKU/nama, filter kategori & kondisi stok, halaman detail produk beserta riwayat pergerakan terbaru, serta *soft-disable* otomatis jika barang sudah punya riwayat transaksi.
- **Kategori (`/categories`), Satuan (`/units`), & Supplier (`/suppliers`):** CRUD lengkap dengan pencarian, pagination, dan pencegahan hapus jika data masih digunakan.
- **Import CSV Transaksional (Khusus Admin):**
  - Tersedia di **`/products/import`**, **`/suppliers/import`**, dan **`/categories/import`**.
  - Dilengkapi tombol **Unduh Template CSV**.
  - Validasi ketat: maks. 2 MB, maks. 500 baris data, ekstensi `.csv`, pembersihan UTF-8 BOM, cek duplikat kode di dalam CSV & database, serta pencocokan `category_code`/`unit_code` untuk produk.
  - **All-or-nothing transaction:** Jika ada 1 baris tidak valid, seluruh file ditolak (rollback otomatis) dan daftar kesalahan ditampilkan per nomor baris.
  - Khusus import produk, stok awal selalu diset `0` agar audit stok tetap konsisten.

### 4. Transaksi Barang Masuk & Barang Keluar
- **Barang Masuk (`/stock-in`):** Pencatatan multi-item dari supplier dengan nomor transaksi otomatis (`MSK-YYYYMMDD-XXXX`), harga beli, subtotal otomatis, dan penambahan stok atomik.
- **Barang Keluar (`/stock-out`):** Pencatatan multi-item dengan tujuan/penerima, indikator kecukupan stok *real-time*, dan **penolakan otomatis** di server jika kuantitas melebihi stok tersedia (anti-stok-negatif).
- **Anti Double-Submit:** Dilindungi **submission token** sekali pakai di session (`verifySubmissionToken()`) sehingga transaksi tidak tercatat dua kali meskipun tombol diklik berulang atau permintaan dikirim ulang.
- **Reversal / Pembatalan Resmi (Admin):** Membatalkan transaksi yang sudah diposting tanpa menghapus data asli, mengembalikan stok secara atomik, dan menyimpan alasan serta pelaku pembatalan di tabel `reversals`.
- **Cetak Bukti Transaksi:** Tombol **Cetak Bukti** pada detail `/stock-in/show/{id}` dan `/stock-out/show/{id}` dengan stylesheet `@media print` bersih (tanpa sidebar, topbar, atau tombol layar).

### 5. Monitoring Stok, Riwayat Audit & Penyesuaian Stok
- **Monitoring Stok (`/stock`):** Ringkasan jumlah SKU normal, menipis, dan habis dengan filter cepat.
- **Riwayat Pergerakan Stok (`/stock/history`):** Log audit lengkap (`in`, `out`, `reversal_in`, `reversal_out`, `opening`, `adjustment_in`, `adjustment_out`) yang bisa difilter berdasarkan barang, jenis pergerakan, rentang tanggal, dan kata kunci.
- **Export Riwayat ke CSV (`/stock/history/export-csv`):** Mengunduh log audit sesuai filter aktif (UTF-8 BOM + proteksi *CSV formula injection*, batas 5.000 baris).
- **Penyesuaian Stok (`/stock/adjustments`, Admin):** Menyesuaikan stok sistem dengan hasil *stock opname* fisik disertai alasan wajib dan pencatatan otomatis ke `stock_movements`.

### 6. Pusat Laporan (`/reports`)
- Pilihan jenis laporan: **Data Barang**, **Stok Terkini**, **Barang Masuk**, **Barang Keluar**, dan **Pergerakan Stok**.
- Filter rentang tanggal, kategori, barang, dan kata kunci.
- Mendukung **Tampilan Cetak**, **Export PDF** (`Dompdf`), dan **Export Excel `.xlsx`** (`PhpSpreadsheet`) dengan atribut `data-no-pjax` (unduhan langsung tanpa *double-fetch* PJAX) serta proteksi *formula injection* pada sel teks Excel (`DataType::TYPE_STRING`).

### 7. Manajemen Pengguna (`/users`, Admin)
- CRUD akun Admin dan Petugas Gudang.
- Filter berdasarkan role dan status aktif, detail pengguna, reset password, serta tombol aktif/nonaktif akun.
- **Proteksi Admin Terakhir:** Sistem menolak penonaktifan, penghapusan, atau penurunan role jika akun tersebut adalah Admin aktif terakhir.

### 8. Performa Antarmuka, Navigasi PJAX & Custom CLI
- **Navigasi PJAX *Zero-Blink* (`public/assets/js/gudangku-ui.js`):**
  - Berpindah menu internal tanpa *full-page refresh* dengan mengambil HTML tujuan via `fetch` dan menukar hanya area `#main-content`, `<title>`, serta judul/subjudul topbar.
  - **Transisi *transform-only*:** Konten masuk dengan `translateY(6px) → 0` (`180ms cubic-bezier(0.22, 1, 0.36, 1)`) sementara `opacity` tetap **`1`** agar tidak pernah berkedip kosong.
  - **Sidebar glide terisolasi:** Indikator aktif Cobalt Blue (`.gk-nav-glide`) meluncur `200ms` dengan class `.is-gliding` yang mematikan sementara transisi CSS lain pada `.nav-link` sehingga tidak terjadi konflik animasi.
  - **Guard klik cepat (`AbortController`):** Request lama otomatis dibatalkan bila pengguna mengklik menu lain sebelum response tiba.
  - **Re-inisialisasi otomatis:** Grafik Chart.js dirender instan (`skipAnimation = true`) saat kembali ke `/dashboard`, dan form dinamis (`initStockInForm`, `initStockOutForm`, `initAdjustmentsForm`) otomatis terpasang ulang.
  - **Pengecualian unduhan (`data-no-pjax`):** Link file biner (PDF, Excel, CSV, Template CSV) dan `/logout` selalu diunduh/diakses langsung tanpa melalui PJAX.
- **Aksesibilitas:** Mendukung navigasi keyboard, *focus ring* jelas, target sentuh minimal `44px` di layar kecil, `scrollbar-gutter: stable`, dan `prefers-reduced-motion`.
- **Custom Spark CLI:** Tersedia 5 perintah khusus (`stock:low`, `stock:summary`, `stock:audit`, `report:export`, `user:reset-password`) yang seluruhnya mewarisi `BaseGudangkuCommand`.

---

## Arsitektur & Keamanan

```text
Request HTTP
   │
   ▼
Routes.php ──► Filters (CSRF global, AuthFilter, RoleFilter)
   │
   ▼
Controller (validasi input, token idempotency, koordinasi)
   │
   ▼
Service Layer (StockService, ReportService) ──► transaksi atomik InnoDB + row locking
   │
   ▼
Model (Query Builder, soft delete, filter & pagination)
   │
   ▼
MySQL (13 tabel terelasi)
```

### Tabel Perlindungan Keamanan Berlapis

| Ancaman / Risiko | Mekanisme Perlindungan | Lokasi Implementasi |
|---|---|---|
| Akses tanpa login | `AuthFilter` mengarahkan tamu ke `/login` | `app/Filters/AuthFilter.php` |
| Eskalasi hak akses (Petugas ke rute Admin) | `RoleFilter` (`role:admin`) mengembalikan HTTP `403` | `app/Filters/RoleFilter.php`, `app/Config/Routes.php` |
| Pencurian/kebocoran password | `password_hash(..., PASSWORD_DEFAULT)` & `password_verify()` | `Auth.php`, `Users.php`, `Profile.php`, `UserResetPasswordCommand.php` |
| Cross-Site Request Forgery (CSRF) | Filter `csrf` global pada seluruh `POST` | `app/Config/Filters.php` |
| Transaksi ganda (double submit / replay) | Token idempotency sekali pakai di session (`hash_equals`) | `BaseController::verifySubmissionToken()` |
| *Race condition* & stok minus | Transaksi `InnoDB` + *row locking* terurut (`FOR UPDATE`) | `app/Services/StockService.php` |
| Bentrok nomor transaksi bersamaan | Penangkapan error duplikat `1062` dengan pesan ramah | `StockService::isDuplicateKeyError()` |
| Cross-Site Scripting (XSS) | Escaping output dengan `esc()` di seluruh view | `app/Views/**/*.php` |
| CSV & Excel *Formula Injection* | Prefiks `'` pada CSV & `DataType::TYPE_STRING` pada Excel untuk awalan `=`, `+`, `-`, `@`, `\t`, `\r` | `StockMonitoring::exportHistoryCsv()`, `ReportService::renderExcelBinary()` |
| Upload CSV tidak valid / berbahaya | Validasi ukuran (≤ 2 MB), ekstensi `.csv`, header wajib, ≤ 500 baris, *all-or-nothing* rollback, baca dari temp path | `BaseController::readValidatedCsvUpload()` |

### Mekanisme Transaksi Atomik (`StockService.php`)
Setiap mutasi stok (`createStockIn`, `createStockOut`, `reverseStockIn`, `reverseStockOut`, dan penyesuaian stok) mengikuti urutan ketat berikut:
1. Validasi input item (produk valid, kuantitas bulat `> 0`, harga `>= 0`).
2. Mulai transaksi database (`$this->db->transBegin()`).
3. Kunci baris produk dengan `SELECT ... FOR UPDATE` secara **berurutan berdasarkan ID** (`extractSortedProductIds`) untuk mencegah *deadlock*.
4. Periksa kecukupan stok untuk transaksi keluar atau *reversal* barang masuk — jika `< 0`, lempar `RuntimeException` dan lakukan `transRollback()`.
5. Perbarui `products.stock`, simpan header & detail transaksi, lalu tulis log ke `stock_movements`.
6. Commit (`transCommit()`) hanya jika seluruh langkah sukses; bila terjadi error duplikat nomor transaksi (`1062`), transaksi di-*rollback* dan dikembalikan sebagai pesan ramah agar pengguna dapat menyimpan ulang.

---

## Alur Bisnis & Aturan Wajib

### Alur Transaksi & Audit Stok

```mermaid
flowchart LR
    A[Input Barang Masuk] --> B{Transaksi DB<br/>FOR UPDATE}
    C[Input Barang Keluar] --> B
    D[Penyesuaian Stok<br/>Admin] --> B
    B -->|Barang Keluar > Stok| E[Ditolak Otomatis<br/>Rollback]
    B -->|Valid| F[Update products.stock]
    F --> G[Catat stock_movements]
    G --> H[Status: Posted]
    H -->|Salah Input<br/>Admin| I[Reversal Resmi]
    I --> J[Koreksi Stok + Tabel reversals]
```

### Rumus Perhitungan Stok
```text
Stok Akhir = Stok Awal + Barang Masuk - Barang Keluar ± Penyesuaian Stok (Adjustment) ± Reversal
```

### Aturan Bisnis yang Dijaga Sistem
| No | Aturan | Penjelasan |
|---|---|---|
| 1 | **Anti-Stok-Negatif** | Transaksi barang keluar (maupun *reversal* barang masuk) ditolak otomatis oleh server jika hasilnya membuat stok `< 0`. |
| 2 | **Transaksi Tidak Bisa Diedit/Dihapus** | Transaksi `posted` bersifat permanen untuk menjaga integritas audit; koreksi hanya lewat **Reversal** (Admin). |
| 3 | **Soft-Disable Master Data** | Barang atau supplier yang sudah memiliki riwayat transaksi tidak dihapus permanen, melainkan dinonaktifkan (`is_active = 0`). |
| 4 | **Kategori Terproteksi** | Kategori tidak dapat dihapus selama masih digunakan oleh barang aktif. |
| 5 | **Proteksi Admin Terakhir** | Sistem menolak penonaktifan, penghapusan, atau penurunan role akun Admin aktif terakhir. |
| 6 | **Import CSV All-or-Nothing** | Satu baris error pada file CSV membatalkan seluruh import (*rollback*) agar tidak ada data setengah masuk. |
| 7 | **Stok Awal Import Produk = 0** | Import CSV produk tidak menerima kolom `stock`; penambahan stok wajib melalui transaksi agar `stock_movements` selalu sinkron. |
| 8 | **Satu Kode Transaksi Unik** | Nomor otomatis memakai format `MSK-YYYYMMDD-XXXX` (Masuk), `KLR-YYYYMMDD-XXXX` (Keluar), dan ditangani aman bila terjadi simpan bersamaan. |

---

## Skema Database (13 Tabel)

Seluruh skema dikelola melalui **CodeIgniter Migrations** (`app/Database/Migrations/`):

1. `roles` — Data peran pengguna (`admin`, `petugas`).
2. `users` — Akun pengguna, hash password, role, status aktif, waktu login terakhir.
3. `categories` — Master kategori barang.
4. `units` — Master satuan ukur barang (`PCS`, `BOX`, `KG`, dll.).
5. `suppliers` — Master pemasok barang.
6. `products` — Master produk/SKU, stok aktual, stok minimum, harga beli.
7. `stock_ins` — Header transaksi barang masuk.
8. `stock_in_items` — Detail item barang masuk beserta `purchase_price`.
9. `stock_outs` — Header transaksi barang keluar.
10. `stock_out_items` — Detail item barang keluar.
11. `stock_movements` — Log audit seluruh pergerakan stok (`in`, `out`, `reversal_in`, `reversal_out`, `opening`, `adjustment_in`, `adjustment_out`).
12. `reversals` — Catatan pembatalan resmi transaksi beserta alasan dan pelaku.
13. `stock_adjustments` — Catatan penyesuaian stok (*stock opname*).

---

## Daftar Route Utama

| Akses | Method & Path | Fungsi |
|---|---|---|
| **Publik** | `GET /`, `GET /login`, `POST /login` | Halaman login & proses autentikasi |
| **Publik** | `GET /logout` | Menghancurkan sesi & kembali ke login |
| **Auth** | `GET /dashboard` | Ringkasan KPI, grafik & peringatan stok |
| **Auth** | `GET /profile`, `POST /profile/update` | Lihat & ubah profil pribadi |
| **Auth** | `GET /products`, `GET /products/show/{id}` | Daftar, filter & detail barang |
| **Auth** | `GET /categories`, `GET /units`, `GET /suppliers` | Lihat master data kategori, satuan & supplier |
| **Auth** | `GET /stock-in`, `GET /stock-in/new`, `POST /stock-in/create`, `GET /stock-in/show/{id}` | Lihat, catat & cetak bukti barang masuk |
| **Auth** | `GET /stock-out`, `GET /stock-out/new`, `POST /stock-out/create`, `GET /stock-out/show/{id}` | Lihat, catat & cetak bukti barang keluar |
| **Auth** | `GET /stock`, `GET /stock/history`, `GET /stock/history/export-csv` | Monitoring stok, riwayat audit & export CSV |
| **Auth** | `GET /reports`, `GET /reports/print`, `GET /reports/export-pdf`, `GET /reports/export-excel` | Pusat laporan, cetak, PDF & Excel |
| **Admin** | `GET/POST /users/*` | CRUD pengguna, toggle aktif, reset password |
| **Admin** | `GET/POST /products/*` (termasuk `/products/import`, `/template`) | CRUD & Import CSV barang |
| **Admin** | `GET/POST /categories/*` (termasuk `/categories/import`, `/template`) | CRUD & Import CSV kategori |
| **Admin** | `GET/POST /suppliers/*` (termasuk `/suppliers/import`, `/template`) | CRUD & Import CSV supplier |
| **Admin** | `GET/POST /units/*` | CRUD satuan |
| **Admin** | `POST /stock-in/reverse/{id}`, `POST /stock-out/reverse/{id}` | Reversal / pembatalan resmi transaksi |
| **Admin** | `GET /stock/adjustments`, `POST /stock/adjustments/create` | Penyesuaian stok (*stock opname*) |

---

## Format Import CSV

Seluruh import CSV khusus **Admin**, maksimal **2 MB** & **500 baris data**, mendukung UTF-8 BOM dari Excel, dan memakai transaksi *all-or-nothing*.

| Modul | Kolom Wajib | Kolom Opsional | Aturan Tambahan |
|---|---|---|---|
| **Produk** (`/products/import`) | `code`, `name`, `category_code`, `unit_code` | `purchase_price`, `stock_minimum`, `description`, `is_active` | `category_code` & `unit_code` harus aktif; `stock` awal selalu `0`. |
| **Supplier** (`/suppliers/import`) | `code`, `name` | `contact_name`, `phone`, `email`, `address`, `notes`, `is_active` | Format `email` divalidasi jika diisi; `code` unik. |
| **Kategori** (`/categories/import`) | `code`, `name` | `description`, `is_active` | `code` unik di CSV maupun database; `is_active` hanya `0` atau `1`. |

---

## Struktur Direktori Proyek

```text
ci4-gudangku/
├── app/
│   ├── Commands/
│   │   ├── BaseGudangkuCommand.php  # Base helper parsing opsi CLI
│   │   ├── StockLowCommand.php      # Custom CLI: php spark stock:low
│   │   ├── StockSummaryCommand.php  # Custom CLI: php spark stock:summary
│   │   ├── StockAuditCommand.php    # Custom CLI: php spark stock:audit
│   │   ├── ReportExportCommand.php  # Custom CLI: php spark report:export
│   │   └── UserResetPasswordCommand.php # Custom CLI: php spark user:reset-password
│   ├── Config/                      # App, Cache (writable/cache), Filters, Routes
│   ├── Controllers/
│   │   ├── Auth.php                 # Login & logout
│   │   ├── BaseController.php       # verifySubmissionToken() & readValidatedCsvUpload()
│   │   ├── Dashboard.php            # KPI & data grafik dashboard
│   │   ├── Products.php             # CRUD + Detail + Import CSV produk
│   │   ├── Categories.php           # CRUD + Import CSV kategori
│   │   ├── Units.php                # CRUD satuan
│   │   ├── Suppliers.php            # CRUD + Import CSV supplier
│   │   ├── StockIn.php              # Barang masuk + detail + reversal
│   │   ├── StockOut.php             # Barang keluar + detail + reversal
│   │   ├── StockMonitoring.php      # Monitoring, riwayat, export CSV, adjustments
│   │   ├── Reports.php              # Laporan, cetak, export PDF & Excel
│   │   ├── Users.php                # Manajemen user (khusus Admin)
│   │   └── Profile.php              # Profil pribadi
│   ├── Database/
│   │   ├── Migrations/              # 13 file migrasi tabel
│   │   └── Seeds/                   # RoleSeeder & UserSeeder
│   ├── Filters/                     # AuthFilter & RoleFilter
│   ├── Helpers/                     # role_helper & format/error helper
│   ├── Libraries/
│   │   └── InventoryConstants.php   # Konstanta role, status, tipe pergerakan & laporan
│   ├── Models/                      # 13 Model Eloquent-style CI4
│   ├── Services/
│   │   ├── StockService.php         # Transaksi stok atomik, reversal & adjustment
│   │   └── ReportService.php        # Generator laporan, PDF & Excel
│   └── Views/                       # Template Bootstrap 5 + layouts/main.php
├── public/assets/
│   ├── css/{gudangku-tokens.css, gudangku-app.css}
│   └── js/{gudangku-ui.js, dashboard-charts.js}
└── tests/feature/                   # AllModulesTest, UiModulesTest, SchemaParityTest
```

---

## Panduan Instalasi Lokal

### Persyaratan
- PHP `>= 8.2` dengan ekstensi: `intl`, `mbstring`, `mysqli`, `gd`, `xml`, dan **`zip`** (wajib untuk export Excel `PhpSpreadsheet`).
- MySQL / MariaDB (mis. Laragon atau XAMPP).
- Composer.

### Langkah Setup
```powershell
# 1. Install dependency PHP (termasuk Dompdf & PhpSpreadsheet)
composer install

# 2. Salin & sesuaikan file .env (konfigurasi database lokal)
# database.default.hostname = localhost
# database.default.database = ci4-gudangku
# database.default.username = root
# database.default.password =
# database.default.DBDriver = MySQLi

# 3. Jalankan migrasi 13 tabel & seeder awal
php spark migrate
php spark db:seed RoleSeeder
php spark db:seed UserSeeder

# 4. Jalankan server lokal
php spark serve
```
Buka **`http://localhost:8080`** di browser.

---

## Akun Demo (Development)

| Role | Username | Email | Password |
|---|---|---|---|
| **Admin** | `admin` | `admin@gudangku.local` | `Admin123!` |
| **Petugas Gudang** | `petugas` | `petugas@gudangku.local` | `Petugas123!` |

*(Ganti password dan matikan tombol demo login saat deploy ke `production`.)*

---

## Perintah CLI (Spark)

Seluruh command custom berada di `app/Commands/` dan berada di grup `Gudangku`:

| Command | Opsi / Argumen | Fungsi |
|---|---|---|
| `php spark stock:low` | `--status all\|low\|out` | Menampilkan daftar barang dengan stok habis (`out`) atau menipis (`low`), default `all`. |
| `php spark stock:summary` | `--days <N>` (default `30`) | Menampilkan ringkasan stok gudang, nilai persediaan, dan aktivitas transaksi `N` hari terakhir. |
| `php spark stock:audit` | *(tanpa opsi)* | Memverifikasi konsistensi `products.stock` terhadap log `stock_movements` dan mendeteksi stok negatif. |
| `php spark report:export` | `--type`, `--format pdf\|xlsx`, `--from`, `--to`, `--out` | Mengekspor laporan (`products`, `stock`, `stock_in`, `stock_out`, `movements`) ke PDF/Excel (default simpan ke `writable/exports/`). |
| `php spark user:reset-password` | `<username_or_email>` `--password <baru>` | Mereset password akun Admin/Petugas (min. 6 karakter; meminta input interaktif bila `--password` tidak diisi). |

### Contoh Penggunaan
```powershell
# Bawaan CodeIgniter 4
php spark routes
php spark migrate:status

# Operasional & Monitoring Gudangku
php spark stock:low
php spark stock:low --status=low
php spark stock:low --status=out
php spark stock:summary --days=7
php spark stock:audit

# Export Laporan dari Terminal
php spark report:export --type=stock --format=pdf
php spark report:export --type=stock_in --format=xlsx --from=2026-12-01 --to=2026-12-31

# Recovery Password Akun
php spark user:reset-password admin --password=PasswordBaru123
```

---

## Pengujian & Verifikasi Kualitas

Rangkaian pengujian fitur berada di folder `tests/feature/`:
- **`AllModulesTest.php`** — Pengujian end-to-end seluruh modul (auth, master data, transaksi, laporan).
- **`UiModulesTest.php`** — Pengujian tampilan dan rute antarmuka.
- **`CliCommandsTest.php`** — Pengujian perintah custom Spark CLI.
- **`SchemaParityTest.php`** — Memastikan kolom & tabel penting (`stock_in_items.purchase_price`, `stock_adjustments`, enum `adjustment_in`/`adjustment_out`, serta query `StockInModel::getFilteredList()`) sinkron dengan database lokal.

Pengecekan cepat yang dapat dijalankan kapan saja:
```powershell
# Jalankan seluruh test PHPUnit
composer test

# Cek status migrasi & konsistensi stok
php spark migrate:status
php spark stock:audit
```

---

## Panduan & Alur Presentasi

Urutan demo yang disarankan (±10 menit) agar seluruh nilai sistem terlihat jelas:

1. **Pembukaan & Masalah (1 menit):** Jelaskan mengapa gudang butuh sistem terpusat (menghindari stok minus, input ganda, dan catatan tidak terlacak).
2. **Login & Hak Akses (1 menit):** Login sebagai **Admin**; tunjukkan proteksi role (bisa juga dicoba cepat dengan akun **Petugas** yang mendapat halaman `403` saat membuka `/users`).
3. **Dashboard & Navigasi Halus (1 menit):** Tunjukkan 4 KPI, grafik Chart.js, notifikasi stok minimum, pencarian cepat `Ctrl+K`, dan transisi PJAX mulus antar menu + animasi *sidebar glide*.
4. **Master Data & Import CSV (2 menit):** Buka `/products/import` (atau `/suppliers/import`), unduh template, demonstrasikan bahwa **1 baris salah membatalkan seluruh import** (*rollback* otomatis), lalu impor file valid.
5. **Transaksi Barang Masuk & Keluar (2 menit):**
   - Buat transaksi **Barang Masuk** multi-item → tunjukkan stok bertambah & **Cetak Bukti** (Print Preview bersih tanpa sidebar).
   - Coba buat **Barang Keluar** melebihi stok → tunjukkan penolakan otomatis anti-stok-negatif.
   - Demonstrasikan **Reversal** (khusus Admin) dan jelaskan mengapa transaksi tidak dihapus permanen.
6. **Audit Stok, Adjustment & Laporan (2 menit):** Tunjukkan `/stock/history` + **Export CSV**, lakukan contoh **Penyesuaian Stok** (`/stock/adjustments`), dan buka `/reports` untuk **Print / PDF / Excel**.
7. **Demonstrasi CLI & Penutup (1 menit):** Jalankan `php spark stock:low` di terminal untuk memperlihatkan monitoring stok lewat CLI, lalu ringkas teknologi & keamanan sistem.

### Contoh Kalimat Pembuka Presentasi
> *"Gudangku adalah sistem manajemen gudang berbasis CodeIgniter 4 dan MySQL yang dirancang untuk menghilangkan tiga masalah utama gudang manual: stok minus, input ganda, dan mutasi barang yang tidak terlacak. Setiap transaksi berjalan dalam transaksi database atomik dengan jejak audit lengkap, pemisahan akses Admin dan Petugas, import CSV massal yang aman, serta laporan siap cetak/PDF/Excel."*

### Poin Penting untuk Dijawab Saat Sesi Tanya-Jawab
- **Kenapa tidak ada registrasi mandiri publik?** Karena Gudangku adalah sistem internal; akun dibuat dan dikontrol oleh **Admin** lewat `/users` agar tidak sembarang orang bisa mengubah stok gudang.
- **Bagaimana mencegah stok minus jika 2 petugas input bersamaan?** Menggunakan transaksi `InnoDB` + *row locking* (`SELECT ... FOR UPDATE`) di `StockService.php`.
- **Bagaimana jika ada salah input transaksi yang sudah diposting?** Menggunakan **Reversal** sehingga data lama tetap ada sebagai jejak audit dan saldo stok dikoreksi otomatis.
- **Kenapa import CSV menolak seluruh file jika 1 baris salah?** Pendekatan *all-or-nothing* mencegah data masuk setengah-setengah yang membingungkan petugas.
- **Apa keunggulan fitur CLI `php spark stock:low`?** Memungkinkan pengecekan cepat barang kritis langsung dari terminal atau dijadwalkan otomatis tanpa perlu membuka browser.
- **Kenapa perpindahan halaman terasa mulus tanpa kedip?** Menggunakan PJAX *in-shell* dengan transisi konten *transform-only* (`opacity: 1` konstan, `translateY(6px) → 0`), *sidebar glide* terisolasi (`.is-gliding`), dan render instan grafik Chart.js saat kembali ke dashboard — tetap mendukung tombol *Back/Forward* browser dan `prefers-reduced-motion`.

---

## Troubleshooting Umum

| Masalah | Penyebab | Solusi |
|---|---|---|
| `Class "Dompdf\Options" not found` atau `Class "PhpOffice\PhpSpreadsheet\Spreadsheet" not found` | Package PDF/Excel belum terpasang di `vendor/` | Aktifkan `extension=zip` di `php.ini` (hapus tanda `;`), restart Laragon/server, lalu jalankan `composer install`. |
| `CacheException: Cache unable to write to "/tmp/"` saat menjalankan `php spark` | Path cache file menunjuk ke `/tmp/` | Pastikan `app/Config/Cache.php` memakai `'storePath' => WRITEPATH . 'cache/'`. |
| Error kolom/tabel tidak ditemukan setelah *pull* kode baru | Migrasi terbaru belum dijalankan di DB lokal | Jalankan `php spark migrate` lalu cek `php spark migrate:status`. |
| Perubahan tampilan CSS/JS belum muncul | Cache browser | Tekan `Ctrl + Shift + R` (*hard refresh*). |

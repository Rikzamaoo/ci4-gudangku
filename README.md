# Gudangku — Warehouse Management System

**Gudangku** adalah aplikasi sistem informasi manajemen gudang (*Warehouse Management System*) berbasis web yang dibangun dengan **CodeIgniter 4 (MVC)** dan **MySQL**. Aplikasi ini dirancang untuk mengelola inventaris pada satu gudang secara terstruktur, menggantikan pencatatan manual atau spreadsheet dengan alur digital yang terintegrasi.

---

## Daftar Isi

- [Tech Stack](#tech-stack)
- [Peran Pengguna & Hak Akses](#peran-pengguna--hak-akses)
- [Status Implementasi Fitur](#status-implementasi-fitur)
- [Struktur Direktori Proyek](#struktur-direktori-proyek)
- [Skema Database (12 Tabel)](#skema-database-12-tabel)
- [Persyaratan Server](#persyaratan-server)
- [Panduan Instalasi Lokal](#panduan-instalasi-lokal)
- [Akun Demo (Development)](#akun-demo-development)
- [Daftar Route Utama](#daftar-route-utama)
- [Troubleshooting Umum](#troubleshooting-umum)
- [Dokumentasi Terkait](#dokumentasi-terkait)

---

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend Framework | CodeIgniter 4 (`v4.7.x`), arsitektur MVC |
| Bahasa Pemrograman | PHP `>= 8.2` |
| Database | MySQL / MariaDB (engine `InnoDB`) |
| Frontend & UI | HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons 1.11 |
| Visualisasi Data | Chart.js 4.4 (Grouped Pill-Bar & Concentric Radial Arc) |
| Tipografi | Plus Jakarta Sans (`tabular-nums` untuk metrik & stok) |
| Keamanan | `AuthFilter`, `RoleFilter`, CSRF Protection, Password Hashing |

---

## Peran Pengguna & Hak Akses

Sistem membagi pengguna menjadi dua role:

| Fitur / Modul | Admin | Petugas Gudang |
|---|---|---|
| Dashboard Inventaris | Akses Penuh | Lihat Ringkasan |
| Data Produk (`/products`) | CRUD Penuh | Lihat Data |
| Kategori (`/categories`) | CRUD Penuh | Lihat Data |
| Satuan (`/units`) | CRUD Penuh | Lihat Data |
| Supplier (`/suppliers`) | CRUD Penuh | Lihat Data |
| Barang Masuk & Keluar *(Planned)* | Akses Penuh | Catat & Lihat |
| Monitoring & Laporan *(Planned)* | Akses Penuh | Lihat |
| Manajemen User (`/users`) *(Planned)* | CRUD Penuh | Tidak Ada Akses (`403`) |

---

## Status Implementasi Fitur

### Sudah Aktif
- **Autentikasi & Otorisasi:** Login menggunakan username atau email (`Auth::login`), logout (`Auth::logout`), session regeneration, proteksi rute via `AuthFilter` & `RoleFilter`, proteksi CSRF global, serta tombol akses cepat demo (khusus non-`production`).
- **Dashboard Bento (`Dashboard::index`):**
  - 4 kartu KPI: Total Stok Unit, Total Jenis Barang, Barang Masuk (Posted), dan Barang Keluar (Posted).
  - Grafik **Pergerakan Transaksi** 7 bulan terakhir (Grouped Pill-Bar Chart).
  - Grafik **Statistik Status Stok** (Concentric Radial Arc: *Normal*, *Low Stock*, *Out of Stock*).
  - Daftar **Stok Minimum** / **Distribusi Kategori** serta notifikasi stok kritis pada topbar.
- **Master Data CRUD:**
  - **Produk (`/products`):** Pencarian kode/nama, filter kategori, pagination, status aktif, stok minimum, validasi kode SKU unik.
  - **Kategori (`/categories`):** Pencarian, pagination, CRUD lengkap (Admin).
  - **Satuan (`/units`):** Pencarian, pagination, CRUD lengkap (Admin).
  - **Supplier (`/suppliers`):** Pencarian, pagination, CRUD lengkap dengan data kontak, telepon, email, alamat, dan catatan (Admin).

### Dalam Pengembangan (`ComingSoon`)
Rute berikut sudah terdaftar namun sementara diarahkan ke halaman `ComingSoon`:
- Transaksi **Barang Masuk** (`/stock-in`) & **Barang Keluar** (`/stock-out`)
- **Monitoring Stok** & Riwayat Pergerakan Stok (`/stock`)
- **Laporan Inventaris** (`/reports` — PDF, Excel, Print)
- **Manajemen User** (`/users`)

---

## Struktur Direktori Proyek

```text
ci4-gudangku/
├── app/
│   ├── Config/
│   │   ├── App.php              # Konfigurasi umum & timezone (Asia/Jakarta)
│   │   ├── Filters.php          # Alias auth, role, dan filter global CSRF
│   │   └── Routes.php           # Definisi rute publik, auth, dan role:admin
│   ├── Controllers/
│   │   ├── Auth.php             # Login & logout
│   │   ├── Dashboard.php        # Query metrik & grafik dashboard
│   │   ├── Products.php         # CRUD Data Produk
│   │   ├── Categories.php       # CRUD Kategori
│   │   ├── Units.php            # CRUD Satuan
│   │   ├── Suppliers.php        # CRUD Supplier
│   │   └── ComingSoon.php       # Placeholder modul yang belum aktif
│   ├── Database/
│   │   ├── Migrations/          # 12 file migrasi tabel database
│   │   └── Seeds/               # RoleSeeder & UserSeeder
│   ├── Filters/
│   │   ├── AuthFilter.php       # Redirect ke /login jika belum login
│   │   └── RoleFilter.php       # Return HTTP 403 jika role tidak sesuai
│   ├── Helpers/
│   │   └── role_helper.php      # Helper is_admin() dan is_petugas()
│   ├── Models/                  # UserModel, ProductModel, CategoryModel, UnitModel, SupplierModel
│   └── Views/
│       ├── auth/login.php
│       ├── dashboard/index.php
│       ├── layouts/main.php     # App Shell (Sidebar, Topbar, Quick Search, Toast)
│       ├── products/, categories/, units/, suppliers/
│       └── errors/{403.php, coming_soon.php}
├── public/
│   └── assets/
│       ├── css/{gudangku-tokens.css, gudangku-app.css}
│       └── js/{gudangku-ui.js, dashboard-charts.js}
├── PRD_Gudangku_v1.0.md
├── PRODUCT.md
└── design.md
```

---

## Skema Database (12 Tabel)

Tabel dibangun melalui `php spark migrate`:

1. `roles` — Data role pengguna (`admin`, `petugas`)
2. `users` — Akun pengguna, hash password, status aktif, `last_login_at`
3. `categories` — Master kategori barang
4. `units` — Master satuan barang
5. `suppliers` — Master data supplier
6. `products` — Master produk (`code` unik, stok aktual, stok minimum, harga beli, kategori, satuan)
7. `stock_ins` — Header transaksi barang masuk
8. `stock_in_items` — Detail item transaksi barang masuk
9. `stock_outs` — Header transaksi barang keluar
10. `stock_out_items` — Detail item transaksi barang keluar
11. `stock_movements` — Log riwayat pergerakan stok
12. `reversals` — Catatan pembatalan (*reversal*) transaksi yang sudah diposting

---

## Persyaratan Server

- **PHP `>= 8.2`** dengan ekstensi aktif: `intl`, `mbstring`, `json`, `mysqlnd`, `curl`
- **Composer**
- **MySQL / MariaDB** (Laragon atau XAMPP)

---

## Panduan Instalasi Lokal

1. **Clone / buka folder proyek, lalu install dependensi PHP:**
   ```powershell
   composer install
   ```

2. **Buat database MySQL:**
   Buat database baru bernama `ci4-gudangku` melalui phpMyAdmin, HeidiSQL, atau CLI MySQL.

3. **Konfigurasi file `.env`:**
   Pastikan pengaturan environment dan database di `.env` sesuai dengan server lokal Anda:
   ```ini
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = ci4-gudangku
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Jalankan migrasi dan seeder awal:**
   ```powershell
   php spark migrate
   php spark db:seed RoleSeeder
   php spark db:seed UserSeeder
   ```

5. **Jalankan aplikasi:**
   - Menggunakan server bawaan CodeIgniter:
     ```powershell
     php spark serve
     ```
     Buka `http://localhost:8080` di browser.
   - Atau jika menggunakan Virtual Host Laragon/Apache/Nginx, arahkan **Document Root** ke folder `public/` (bukan root proyek).

---

## Akun Demo (Development)

Setelah menjalankan `RoleSeeder` dan `UserSeeder`, gunakan akun berikut untuk masuk:

| Role | Email / Username | Password |
|---|---|---|
| **Admin** | `admin@gudangku.local` atau `admin` | `Admin123!` |
| **Petugas Gudang** | `petugas@gudangku.local` atau `petugas` | `Petugas123!` |

> [!WARNING]
> Pada mode `CI_ENVIRONMENT = development`, halaman login menampilkan tombol **Akses Cepat Demo (1-Klik)**. Selalu ubah ke `CI_ENVIRONMENT = production` sebelum men-deploy aplikasi ke server publik atau jaringan bersama.

---

## Daftar Route Utama

| Method | Path | Akses | Keterangan |
|---|---|---|---|
| `GET` | `/`, `/login` | Publik | Halaman login |
| `POST` | `/login` | Publik | Proses autentikasi (dilindungi CSRF) |
| `GET` | `/logout` | Terautentikasi | Akhiri session |
| `GET` | `/dashboard` | Admin, Petugas | Dashboard ringkasan inventaris |
| `GET` | `/products`, `/categories`, `/units`, `/suppliers` | Admin, Petugas | Lihat daftar master data |
| `GET/POST` | `/products/*`, `/categories/*`, `/units/*`, `/suppliers/*` | Admin | Tambah, edit, dan hapus master data |
| `GET` | `/stock-in`, `/stock-out`, `/stock`, `/reports` | Admin, Petugas | Halaman `ComingSoon` |
| `GET` | `/users` | Admin | Halaman `ComingSoon` |

---

## Troubleshooting Umum

- **`Failed opening required '.../vendor/codeigniter4/framework/system/Boot.php'`**  
  Folder `vendor/` belum tersedia. Jalankan `composer install` pada root proyek.
- **`Whoops! We seem to have hit a snag` atau `Table 'ci4-gudangku.users' doesn't exist`**  
  Tabel database belum dibuat. Jalankan `php spark migrate` lalu `php spark db:seed RoleSeeder` dan `php spark db:seed UserSeeder`.
- **Halaman 404 saat akses via Laragon / Apache**  
  Pastikan Document Root Virtual Host mengarah ke `public/` dan modul `mod_rewrite` Apache aktif.

---

## Dokumentasi Terkait

- [PRD_Gudangku_v1.0.md](PRD_Gudangku_v1.0.md) — Spesifikasi kebutuhan produk, aturan bisnis (`BR-01`–`BR-09`), kebutuhan fungsional (`FR-01`–`FR-11`), dan rencana pengembangan.
- [PRODUCT.md](PRODUCT.md) — Ringkasan product truth, pengguna utama, dan batasan v1.0.
- [design.md](design.md) — Design system tokens, struktur Bento UI, spesifikasi animasi, dan site map aplikasi.

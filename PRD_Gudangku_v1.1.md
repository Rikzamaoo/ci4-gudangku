# PRODUCT REQUIREMENTS DOCUMENT (PRD)

# GUDANGKU --- Warehouse Management System

**Dokumen:** Product Requirements Document\
**Nama Produk:** Gudangku\
**Jenis Produk:** Web-Based Inventory Management System\
**Versi Dokumen:** 1.1\
**Status:** Revisi Terbatas v1.1 (Baseline Tugas & Implementasi)\
**Framework:** CodeIgniter 4 (CI4)\
**Database:** MySQL\
**Deployment:** Localhost\
**Arsitektur:** Model-View-Controller (MVC)

------------------------------------------------------------------------

# 1. Executive Summary

## 1.1 Product Overview

Gudangku merupakan aplikasi sistem informasi manajemen gudang berbasis
web yang dirancang untuk membantu pengelolaan inventaris barang secara
terstruktur, efisien, dan terintegrasi.

Sistem menyediakan fasilitas pengelolaan data barang, kategori, satuan,
supplier, transaksi barang masuk, transaksi barang keluar, monitoring
stok, riwayat pergerakan stok, dashboard, serta laporan persediaan.

Gudangku dikembangkan menggunakan CodeIgniter 4 dengan database MySQL
dan menerapkan arsitektur Model-View-Controller (MVC). Sistem ditujukan
untuk satu gudang dengan dua jenis pengguna, yaitu Admin dan Petugas
Gudang.

## 1.2 Product Vision

Menjadi sistem manajemen gudang yang sederhana, modern, mudah digunakan,
dan mampu meningkatkan akurasi pengelolaan inventaris melalui pencatatan
stok dan transaksi yang terintegrasi.

## 1.3 Product Mission

1.  Menyediakan sistem pencatatan inventaris secara digital.
2.  Mempermudah pengelolaan data barang dan informasi persediaan.
3.  Mengotomatisasi perhitungan stok berdasarkan transaksi.
4.  Menyediakan riwayat perubahan stok yang transparan.
5.  Menyediakan laporan inventaris yang mudah diakses.
6.  Mengelola akses sistem berdasarkan tanggung jawab pengguna.

------------------------------------------------------------------------

# 2. Project Background

## 2.1 Background

Pengelolaan gudang membutuhkan pencatatan yang konsisten terhadap
seluruh barang yang tersedia, barang masuk, dan barang keluar.

Pencatatan manual atau spreadsheet yang tidak terintegrasi dapat
menimbulkan beberapa permasalahan, seperti:

-   Kesulitan mengetahui jumlah stok terbaru.
-   Kesalahan perhitungan persediaan.
-   Kesulitan mencari data barang.
-   Tidak tersedianya riwayat transaksi secara terpusat.
-   Kesulitan membuat laporan stok.
-   Risiko kehilangan atau ketidaksesuaian data.

Gudangku dikembangkan sebagai solusi digital untuk mengintegrasikan
aktivitas tersebut dalam satu aplikasi.

## 2.2 Problem Statement

Permasalahan utama yang ingin diselesaikan:

1.  Belum tersedianya sistem terpusat untuk mengelola inventaris.
2.  Pencatatan barang masuk dan keluar belum terintegrasi dengan stok.
3.  Monitoring ketersediaan barang membutuhkan proses manual.
4.  Riwayat pergerakan stok sulit ditelusuri.
5.  Pembuatan laporan persediaan membutuhkan waktu.

## 2.3 Proposed Solution

Gudangku menyediakan satu platform berbasis web yang mengintegrasikan:

-   Master data inventaris.
-   Manajemen pengguna.
-   Transaksi barang masuk.
-   Transaksi barang keluar.
-   Penghitungan stok otomatis.
-   Riwayat pergerakan stok.
-   Dashboard monitoring.
-   Laporan inventaris.

------------------------------------------------------------------------

# 3. Product Objectives

## 3.1 Primary Objectives

  -----------------------------------------------------------------------
  ID                      Objective               Indikator Keberhasilan
  ----------------------- ----------------------- -----------------------
  OBJ-01                  Digitalisasi inventaris Data barang tersimpan
                                                  di database

  OBJ-02                  Akurasi stok            Stok berubah otomatis
                                                  berdasarkan transaksi

  OBJ-03                  Efisiensi transaksi     Transaksi dapat dicatat
                                                  melalui sistem

  OBJ-04                  Transparansi stok       Tersedia riwayat
                                                  pergerakan stok

  OBJ-05                  Kemudahan monitoring    Dashboard menampilkan
                                                  ringkasan inventaris

  OBJ-06                  Pelaporan               Laporan dapat difilter
                                                  dan diekspor
  -----------------------------------------------------------------------

## 3.2 Success Metrics

Target keberhasilan versi pertama:

-   Seluruh data master dapat dikelola melalui CRUD.
-   Seluruh transaksi valid memperbarui stok secara otomatis.
-   Sistem menolak transaksi barang keluar melebihi stok.
-   Setiap perubahan stok tercatat dalam riwayat.
-   Pengguna hanya dapat mengakses fitur sesuai role.
-   Laporan dapat ditampilkan berdasarkan periode.
-   Tidak ditemukan kesalahan kritis pada pengujian sistem.

------------------------------------------------------------------------

# 4. Target Users & User Roles

Gudangku menggunakan dua role pengguna.

## 4.1 Admin

Admin merupakan pengguna dengan hak akses tertinggi.

Tanggung jawab:

-   Mengakses dashboard.
-   Mengelola akun pengguna.
-   Mengelola data barang.
-   Mengelola kategori.
-   Mengelola satuan.
-   Mengelola supplier.
-   Mengelola transaksi barang masuk.
-   Mengelola transaksi barang keluar.
-   Melihat laporan.
-   Melakukan penyesuaian stok melalui prosedur khusus jika fitur
    diaktifkan.
-   Mengelola profil akun.

## 4.2 Petugas Gudang

Petugas Gudang bertanggung jawab terhadap aktivitas operasional gudang.

Tanggung jawab:

-   Mengakses dashboard operasional.
-   Melihat data barang.
-   Melihat kategori dan satuan.
-   Melihat supplier.
-   Mencatat barang masuk.
-   Mencatat barang keluar.
-   Melihat riwayat transaksi.
-   Melihat informasi stok.
-   Melihat laporan operasional sesuai izin.

Petugas tidak memiliki akses untuk mengelola akun pengguna dan
konfigurasi sistem.

## 4.3 Role Permission Matrix

  Fitur               Admin         Petugas
  ------------------- ------------- -------------
  Dashboard           Full          View
  User Management     Full          No Access
  Data Barang         Full          View
  Kategori            Full          View
  Satuan              Full          View
  Supplier            Full          View
  Barang Masuk        Full          Create/View
  Barang Keluar       Full          Create/View
  Riwayat Transaksi   Full          View
  Monitoring Stok     Full          View
  Laporan             Full          View
  Stock Adjustment    Full          No Access
  Profile             Own Profile   Own Profile

**Ketentuan:** Hak akses transaksi harus mengikuti status dan aturan
bisnis. Transaksi yang sudah diposting tidak boleh diedit atau dihapus
langsung tanpa mekanisme pembatalan (reversal) dan pencatatan audit.

------------------------------------------------------------------------

# 5. Product Scope

## 5.1 In Scope

Fitur yang termasuk dalam versi pertama:

### A. Authentication

-   Login.
-   Logout.
-   Session management.
-   Password hashing.
-   Role-based access control.
-   Proteksi halaman berdasarkan autentikasi.

### B. Dashboard

-   Total jenis barang.
-   Total kategori.
-   Total supplier.
-   Total stok.
-   Jumlah transaksi barang masuk.
-   Jumlah transaksi barang keluar.
-   Daftar stok minimum.
-   Grafik transaksi.
-   Aktivitas terbaru.

### C. User Management

-   Create user (pembuatan akun pengguna baru dilakukan oleh Admin melalui halaman Manajemen User; tidak terdapat *public self-registration* karena sistem bersifat internal gudang).
-   Read user (daftar pengguna, pencarian nama/username/email, serta filter role dan status aktif).
-   Update user (perubahan identitas, role, dan status keaktifan).
-   Menonaktifkan dan mengaktifkan akun user (dengan perlindungan akun Admin aktif terakhir).
-   Pengaturan role (`admin` dan `petugas`).
-   Reset password oleh Admin (wajib disimpan menggunakan hashing password).

### D. Category Management

-   Tambah kategori.
-   Lihat kategori.
-   Edit kategori.
-   Hapus kategori jika tidak digunakan.

### E. Unit Management

-   Tambah satuan.
-   Lihat satuan.
-   Edit satuan.
-   Hapus satuan jika tidak digunakan.

### F. Supplier Management

-   Tambah supplier.
-   Lihat supplier.
-   Edit supplier.
-   Hapus atau menonaktifkan supplier.

Atribut supplier:

-   Kode supplier.
-   Nama supplier.
-   Nama kontak.
-   Nomor telepon.
-   Email.
-   Alamat.
-   Keterangan.

### G. Product Management

-   Tambah barang.
-   Lihat barang.
-   Edit barang.
-   Hapus atau menonaktifkan barang.
-   Upload foto.
-   Pencarian barang.
-   Filter kategori.
-   Filter status stok.

Atribut barang:

-   ID barang.
-   SKU / kode barang.
-   Nama barang.
-   Kategori.
-   Satuan.
-   Harga beli.
-   Stok saat ini.
-   Stok minimum.
-   Deskripsi.
-   Foto.
-   Status aktif.

### H. Stock In

-   Membuat transaksi barang masuk dengan nomor transaksi unik otomatis.
-   Menambahkan beberapa item dalam satu transaksi dengan kuantitas bilangan bulat `> 0` dan harga beli.
-   Memilih supplier.
-   Mengisi tanggal transaksi dan catatan.
-   Menampilkan detail transaksi, pencarian nomor transaksi, serta filter periode, supplier, dan status.
-   Menampilkan riwayat transaksi serta dukungan prosedur reversal (khusus Admin) untuk koreksi transaksi posted.

### I. Stock Out

-   Membuat transaksi barang keluar dengan nomor transaksi unik otomatis.
-   Menambahkan beberapa item dalam satu transaksi dengan kuantitas bilangan bulat `> 0` dan validasi anti-stok-negatif.
-   Wajib mengisi penerima, departemen, atau tujuan barang.
-   Mengisi tanggal transaksi dan catatan.
-   Menampilkan detail transaksi, pencarian nomor transaksi, serta filter periode, tujuan, dan status.
-   Menampilkan riwayat transaksi serta dukungan prosedur reversal (khusus Admin) untuk koreksi transaksi posted.

### J. Stock Monitoring

-   Melihat jumlah stok.
-   Melihat stok minimum.
-   Menampilkan status stok.
-   Melihat riwayat perubahan stok.
-   Melihat pergerakan stok berdasarkan barang.

### K. Reporting

-   Laporan data barang.
-   Laporan stok.
-   Laporan barang masuk.
-   Laporan barang keluar.
-   Laporan pergerakan stok.
-   Filter tanggal.
-   Filter kategori.
-   Filter barang.
-   Export PDF.
-   Export Excel.
-   Print laporan.

## 5.2 Out of Scope

Fitur berikut tidak termasuk dalam versi pertama:

-   Multi warehouse.
-   Integrasi marketplace.
-   Integrasi payment gateway.
-   Integrasi akuntansi.
-   Integrasi ERP.
-   Aplikasi Android atau iOS.
-   Barcode scanner.
-   QR code inventory.
-   Integrasi supplier eksternal.
-   Notifikasi WhatsApp.
-   Cloud synchronization.
-   Multi-company management.

Fitur tersebut dapat dipertimbangkan untuk pengembangan versi
berikutnya.

------------------------------------------------------------------------

# 6. Functional Requirements

## FR-01 Authentication

Sistem harus:

1.  Menyediakan halaman login.
2.  Memvalidasi username/email dan password.
3.  Memastikan password disimpan menggunakan hashing.
4.  Mengarahkan pengguna ke dashboard setelah login berhasil.
5.  Menolak akses halaman internal tanpa autentikasi.
6.  Memeriksa role pengguna.
7.  Menyediakan fitur logout.
8.  Mengelola session secara aman.

## FR-02 Dashboard

Sistem harus:

1.  Menampilkan statistik inventaris.
2.  Menampilkan total jenis barang.
3.  Menampilkan jumlah stok.
4.  Menampilkan total transaksi masuk dan keluar.
5.  Menampilkan daftar barang dengan stok minimum.
6.  Menampilkan grafik transaksi.
7.  Menampilkan aktivitas terbaru.

## FR-03 User Management

Sistem harus:

1.  Menampilkan seluruh pengguna dari database beserta fitur pencarian (nama, username, email) dan filter (role, status aktif).
2.  Menyediakan pembuatan akun pengguna baru oleh Admin melalui form Manajemen User (tanpa registrasi mandiri publik) dengan validasi nama, username, email, role, password, dan konfirmasi password.
3.  Mengubah informasi pengguna dan mereset password tanpa menampilkan password asli/hash.
4.  Mengatur role pengguna (`admin` / `petugas`).
5.  Mengaktifkan dan menonaktifkan pengguna.
6.  Memvalidasi email dan username unik (termasuk pengecualian ID saat edit).
7.  Melindungi agar Admin aktif terakhir tidak dapat dinonaktifkan, diturunkan rolenya, atau dihapus.

## FR-04 Category Management

Sistem harus menyediakan CRUD kategori dengan pencarian kode/nama, validasi kode unik serta nama kategori, dan
perlindungan terhadap penghapusan kategori yang masih digunakan produk.

## FR-05 Unit Management

Sistem harus menyediakan CRUD satuan dengan pencarian kode/nama, validasi kode unik serta nama satuan, dan
perlindungan terhadap penghapusan satuan yang masih digunakan produk.

## FR-06 Supplier Management

Sistem harus menyediakan CRUD supplier dengan validasi data kontak dan
pencarian supplier.

## FR-07 Product Management

Sistem harus:

1.  Menyediakan CRUD barang.
2.  Membuat kode barang yang unik.
3.  Menghubungkan barang dengan kategori.
4.  Menghubungkan barang dengan satuan.
5.  Menyimpan informasi stok minimum.
6.  Mendukung upload foto barang.
7.  Menampilkan status stok.
8.  Menolak penghapusan permanen barang yang memiliki riwayat transaksi.
9.  Menyediakan pencarian dan filter.

## FR-08 Stock In

Sistem harus:

1.  Menghasilkan nomor transaksi otomatis.
2.  Menyediakan input beberapa barang dalam satu transaksi.
3.  Memvalidasi kuantitas lebih dari nol.
4.  Menyimpan informasi supplier.
5.  Menambahkan stok berdasarkan detail transaksi.
6.  Mencatat setiap perubahan stok.
7.  Menyimpan identitas pengguna yang membuat transaksi.
8.  Menjaga konsistensi database melalui database transaction.

## FR-09 Stock Out

Sistem harus:

1.  Menghasilkan nomor transaksi otomatis.
2.  Menyediakan input beberapa barang.
3.  Memvalidasi jumlah barang yang dikeluarkan.
4.  Memeriksa ketersediaan stok.
5.  Menolak transaksi jika stok tidak mencukupi.
6.  Mengurangi stok berdasarkan detail transaksi.
7.  Mencatat setiap perubahan stok.
8.  Menyimpan identitas pengguna yang membuat transaksi.
9.  Menjaga konsistensi database melalui database transaction.

## FR-10 Stock Monitoring

Sistem harus:

1.  Menampilkan stok terkini beserta satuan dan stok minimum.
2.  Mengidentifikasi stok minimum dan menghitung status stok (*Normal*, *Low Stock*, *Out of Stock*).
3.  Menyediakan pencarian kode/nama barang, filter kategori, dan filter status stok dengan pagination.
4.  Menampilkan riwayat pergerakan barang (`stock_movements`) lengkap dengan sumber transaksi, jenis pergerakan, perubahan jumlah, saldo akhir, waktu, dan pengguna.
5.  Menyediakan filter riwayat berdasarkan barang, jenis pergerakan, kata kunci, dan periode.
6.  Menyediakan prosedur khusus *Stock Adjustment* (khusus Admin) pada rilis pertama untuk penyesuaian stok opname yang otomatis mencatat `stock_movements`; perubahan stok langsung dari halaman monitoring dilarang.

## FR-11 Reporting

Sistem harus:

1.  Menampilkan laporan inventaris.
2.  Menampilkan laporan berdasarkan rentang tanggal.
3.  Menampilkan laporan barang masuk.
4.  Menampilkan laporan barang keluar.
5.  Menampilkan laporan stok.
6.  Menyediakan fitur export PDF dan Excel.
7.  Menyediakan fitur cetak.

------------------------------------------------------------------------

# 7. Business Rules

Aturan bisnis wajib diterapkan agar data inventaris tetap konsisten.

## BR-01 Stock Calculation

Stok akhir dihitung berdasarkan:

**Stok Akhir = Stok Awal + Barang Masuk - Barang Keluar + Penyesuaian
Stok.**

## BR-02 Stock In

Setiap transaksi barang masuk yang berhasil diposting akan menambah stok
barang.

Contoh:

-   Stok awal: 100 unit.
-   Barang masuk: 20 unit.
-   Stok akhir: 120 unit.

## BR-03 Stock Out

Setiap transaksi barang keluar yang berhasil diposting akan mengurangi
stok barang.

Contoh:

-   Stok awal: 120 unit.
-   Barang keluar: 30 unit.
-   Stok akhir: 90 unit.

## BR-04 Stock Validation

Sistem tidak boleh mengizinkan stok menjadi negatif.

## BR-05 Minimum Stock

Status barang ditentukan berdasarkan perbandingan stok aktual dengan
stok minimum:

-   **Normal:** stok di atas batas minimum.
-   **Low Stock:** stok sama dengan atau di bawah batas minimum, tetapi
    lebih dari nol.
-   **Out of Stock:** stok sama dengan nol.

## BR-06 Transaction Integrity

Transaksi masuk dan keluar harus diproses secara atomik.

Jika penyimpanan detail transaksi, perubahan stok, atau pencatatan
pergerakan stok gagal, seluruh proses harus dibatalkan.

## BR-07 Transaction History

Transaksi yang sudah diposting tidak boleh dihapus permanen.

Pembatalan transaksi harus menggunakan prosedur reversal yang
menghasilkan pergerakan stok kebalikan dan tetap menyimpan histori.

## BR-08 Product Deletion

Barang yang sudah mempunyai histori transaksi tidak boleh dihapus
permanen.

Barang dapat dinonaktifkan agar tidak muncul dalam pilihan transaksi
baru.

## BR-09 Audit Trail

Setiap transaksi harus mencatat:

-   Nomor transaksi.
-   Tanggal dan waktu.
-   Pengguna yang melakukan transaksi.
-   Barang yang terlibat.
-   Jumlah barang.
-   Jenis pergerakan.
-   Keterangan.

------------------------------------------------------------------------

# 8. User Flow

## 8.1 Authentication Flow

1.  Pengguna membuka aplikasi.
2.  Sistem menampilkan halaman login.
3.  Pengguna memasukkan kredensial.
4.  Sistem melakukan validasi.
5.  Jika berhasil, pengguna diarahkan ke dashboard.
6.  Jika gagal, sistem menampilkan pesan kesalahan.

## 8.2 Product Management Flow

1.  Admin membuka menu barang.
2.  Sistem menampilkan daftar barang.
3.  Admin memilih tambah barang.
4.  Admin mengisi informasi barang.
5.  Sistem melakukan validasi.
6.  Data disimpan ke database.
7.  Sistem menampilkan notifikasi berhasil.

## 8.3 Stock In Flow

1.  Pengguna membuka menu barang masuk.
2.  Pengguna membuat transaksi baru.
3.  Pengguna memilih supplier.
4.  Pengguna menambahkan barang.
5.  Pengguna mengisi jumlah barang.
6.  Pengguna melakukan konfirmasi transaksi.
7.  Sistem memvalidasi data.
8.  Sistem menyimpan transaksi.
9.  Sistem menambahkan stok.
10. Sistem menyimpan stock movement.
11. Sistem menampilkan detail transaksi.

## 8.4 Stock Out Flow

1.  Pengguna membuka menu barang keluar.
2.  Pengguna membuat transaksi baru.
3.  Pengguna memilih barang.
4.  Pengguna memasukkan jumlah barang.
5.  Pengguna mengisi tujuan pengeluaran.
6.  Pengguna melakukan konfirmasi.
7.  Sistem memeriksa ketersediaan stok.
8.  Jika cukup, sistem menyimpan transaksi dan mengurangi stok.
9.  Jika tidak cukup, sistem menolak transaksi.
10. Sistem menampilkan hasil transaksi.

------------------------------------------------------------------------

# 9. Non-Functional Requirements

## NFR-01 Performance

-   Halaman utama ditargetkan dapat dimuat maksimal 3 detik pada
    lingkungan lokal dengan data pengujian yang wajar.
-   Query database harus dioptimalkan.
-   Pagination diterapkan pada tabel data.
-   Pencarian dan filter harus responsif.

## NFR-02 Security

-   Password menggunakan password hashing.
-   Seluruh input wajib divalidasi di server menggunakan CodeIgniter Validation dan pesan error validasi ditampilkan kepada pengguna per field secara informatif.
-   Menggunakan CSRF protection.
-   Mencegah SQL injection melalui Query Builder atau parameter binding.
-   Mencegah XSS melalui escaping output.
-   Menggunakan session management yang aman.
-   Menerapkan role-based authorization.
-   Melindungi halaman dan endpoint dari akses tanpa izin.
-   Validasi upload file berdasarkan tipe dan ukuran.

## NFR-03 Reliability

-   Transaksi stok harus konsisten.
-   Database menggunakan engine yang mendukung transaksi, seperti
    InnoDB.
-   Kesalahan transaksi tidak boleh menghasilkan perubahan stok parsial.
-   Sistem menyediakan mekanisme backup database.

## NFR-04 Usability

-   Tampilan modern dan minimalis.
-   Navigasi mudah dipahami.
-   Form memiliki label yang jelas serta menampilkan pesan error validasi langsung di dekat masing-masing field yang bermasalah.
-   Tersedia notifikasi sukses dan gagal.
-   Tabel mendukung pencarian dan pagination.
-   Tampilan responsif untuk desktop, tablet, dan mobile.

## NFR-05 Maintainability

-   Menggunakan pola MVC CodeIgniter 4.
-   Pemisahan Controller, Model, dan View.
-   Menggunakan migration dan seeder.
-   Penamaan file dan fungsi konsisten.
-   Kode memiliki dokumentasi seperlunya.

## NFR-06 Compatibility

Aplikasi dapat digunakan melalui browser modern seperti:

-   Google Chrome.
-   Mozilla Firefox.
-   Microsoft Edge.
-   Safari.

------------------------------------------------------------------------

# 10. UI/UX Requirements

## 10.1 Design Direction

Konsep visual: **Modern Minimalist Dashboard**.

Karakteristik:

-   Bersih dan profesional.
-   Layout terstruktur.
-   Tipografi mudah dibaca.
-   Navigasi sidebar.
-   Tabel data yang informatif.
-   Form sederhana.
-   Penggunaan warna yang konsisten.
-   Tidak menggunakan dekorasi berlebihan.

## 10.2 Design System

Palet warna awal:

  Elemen           Warna
  ---------------- -------------------
  Primary          Slate / Dark Navy
  Background       Light Gray
  Surface          White
  Text Primary     Dark Slate
  Text Secondary   Gray
  Success          Green
  Warning          Amber
  Danger           Red
  Border           Light Gray

## 10.3 Layout Structure

Komponen utama:

1.  Sidebar navigation.
2.  Top navigation bar.
3.  Page title.
4.  Breadcrumb.
5.  Content area.
6.  Statistics cards.
7.  Data table.
8.  Modal dialog.
9.  Form components.
10. Notification system.

## 10.4 Main Pages

Halaman yang harus dirancang:

1.  Login.
2.  Dashboard.
3.  Data Barang.
4.  Tambah Barang.
5.  Detail Barang.
6.  Kategori.
7.  Satuan.
8.  Supplier.
9.  Barang Masuk.
10. Tambah Barang Masuk.
11. Detail Barang Masuk.
12. Barang Keluar.
13. Tambah Barang Keluar.
14. Detail Barang Keluar.
15. Monitoring Stok.
16. Riwayat Stok.
17. Laporan.
18. User Management.
19. Profile.

------------------------------------------------------------------------

# 11. Database Requirements

Database menggunakan MySQL.

Rancangan tabel utama:

  No.   Table               Keterangan
  ----- ------------------- ----------------------------------
  1     roles               Data role
  2     users               Data pengguna
  3     categories          Kategori barang
  4     units               Satuan barang
  5     suppliers           Supplier
  6     products            Master barang
  7     stock_ins           Header barang masuk
  8     stock_in_items      Detail barang masuk
  9     stock_outs          Header barang keluar
  10    stock_out_items     Detail barang keluar
  11    stock_movements     Riwayat pergerakan stok
  12    reversals           Log pembatalan (reversal) transaksi
  13    stock_adjustments   Penyesuaian stok opname (khusus Admin)

Ketentuan database:

-   Primary key pada setiap tabel.
-   Foreign key untuk relasi.
-   Unique constraint untuk SKU dan nomor transaksi.
-   Index pada kolom pencarian.
-   Timestamp created_at dan updated_at.
-   Soft delete pada master data yang memerlukan histori.
-   Foreign key menggunakan aturan penghapusan yang menjaga histori
    transaksi.

------------------------------------------------------------------------

# 12. Technical Constraints

Teknologi utama:

  Komponen               Teknologi
  ---------------------- ---------------------------
  Backend Framework      CodeIgniter 4
  Programming Language   PHP
  Database               MySQL
  Frontend               HTML, CSS, JavaScript
  CSS Framework          Bootstrap 5
  Icon Library           Bootstrap Icons
  Database Access        CodeIgniter Query Builder
  Architecture           MVC
  Local Server           XAMPP / Laragon
  Version Control        Git
  Repository             GitHub

Ketentuan implementasi:

1.  Menggunakan versi PHP yang kompatibel dengan versi CI4 yang dipilih.
2.  Menggunakan file environment untuk konfigurasi lokal.
3.  Menggunakan CodeIgniter Migrations untuk struktur database.
4.  Menggunakan Seeders untuk data awal.
5.  Menggunakan Filters untuk autentikasi dan otorisasi.
6.  Menggunakan Model untuk pengelolaan data.
7.  Menggunakan Validation untuk input.
8.  Menggunakan Database Transactions untuk transaksi stok.

## 12.1 Spesifikasi Tipe Data PHP (`int`, `string`, `const`, `array`)

Implementasi backend CodeIgniter 4 menerapkan pengetikan PHP (*type declarations* & *return types*) secara eksplisit dan wajar pada layer Konstanta, Model, Service, dan Controller:

-   `int`: digunakan untuk ID entitas (`product_id`, `user_id`, `supplier_id`), jumlah stok (`stock`, `stock_minimum`), kuantitas barang masuk/keluar/adjustment (bilangan bulat), serta hasil hitung/paginasi.
-   `string`: digunakan untuk kode SKU, username, email, nama barang, nomor transaksi (`MSK-...`, `KLR-...`, `ADJ-...`), tujuan pengeluaran, tanggal transaksi, serta status/jenis pergerakan.
-   `const`: digunakan melalui konstanta kelas (misalnya `App\Libraries\InventoryConstants`, `UserModel::ROLE_ADMIN`, `UserModel::ROLE_PETUGAS`, `ProductModel::STATUS_NORMAL/LOW/OUT`, `StockInModel::STATUS_POSTED/REVERSED`, dan konstanta jenis pergerakan/laporan) agar nilai domain konsisten dan bebas *magic string*.
-   `array`: digunakan untuk menampung daftar item multi-baris transaksi masuk/keluar, hasil query tabel, parameter filter, rules validasi, serta dataset dan ringkasan laporan.

## 12.2 Penggunaan CodeIgniter Spark CLI

Pengelolaan aplikasi di lingkungan lokal menggunakan CLI resmi CodeIgniter 4 (`php spark`):

-   `php spark` / `php spark list`: melihat daftar perintah Spark yang tersedia.
-   `php spark serve`: menjalankan server pengembangan lokal CodeIgniter 4.
-   `php spark make:controller`, `php spark make:model`, `php spark make:migration`: generator komponen MVC dan skema database.
-   `php spark migrate` / `php spark migrate:status`: menjalankan dan memeriksa status migrasi tabel MySQL.
-   `php spark db:seed RoleSeeder` / `php spark db:seed UserSeeder`: mengisi data awal role dan akun pengguna ke database lokal.

------------------------------------------------------------------------

# 13. Development Roadmap

Estimasi pengerjaan: **6--8 minggu**.

  Minggu   Aktivitas                       Output
  -------- ------------------------------- ------------------------------------
  1        Requirement & System Planning   PRD, SRS, ERD, Flow
  2        UI/UX Design                    Wireframe, UI Design
  3        Setup & Authentication          Project CI4, Login, Role
  4        Master Data CRUD                Barang, Kategori, Satuan, Supplier
  5        Inventory Transactions          Barang Masuk dan Keluar
  6        Monitoring & Reporting          Dashboard dan Laporan
  7        Testing & QA                    Hasil pengujian
  8        Finalization                    Dokumentasi dan aplikasi final

------------------------------------------------------------------------

# 14. Testing & Acceptance Criteria

## AC-01 Authentication

-   Login dengan kredensial valid berhasil.
-   Login dengan kredensial tidak valid ditolak.
-   Pengguna yang belum login tidak dapat mengakses halaman internal.
-   Petugas tidak dapat mengakses fitur Admin.

## AC-02 CRUD

-   Data dapat ditambahkan.
-   Data dapat ditampilkan.
-   Data dapat diperbarui.
-   Data dapat dihapus atau dinonaktifkan sesuai aturan.
-   Validasi mencegah data tidak lengkap.
-   Duplikasi kode barang ditolak.

## AC-03 Stock In

-   Transaksi masuk dapat disimpan.
-   Stok bertambah sesuai jumlah transaksi.
-   Riwayat stok tercatat.
-   Transaksi gagal tidak mengubah stok.

## AC-04 Stock Out

-   Transaksi keluar dapat disimpan jika stok mencukupi.
-   Stok berkurang sesuai jumlah transaksi.
-   Transaksi melebihi stok ditolak.
-   Stok tidak pernah menjadi negatif.

## AC-05 Reporting

-   Laporan menampilkan data sesuai database.
-   Filter tanggal berjalan.
-   Filter barang berjalan.
-   Export PDF berjalan.
-   Export Excel berjalan.

## AC-06 System Security

-   CSRF protection berjalan.
-   Validasi server berjalan.
-   Role permission berjalan.
-   Pengguna tidak dapat memanipulasi akses hanya dengan mengganti URL.

------------------------------------------------------------------------

# 15. Risks & Mitigation

  Risiko                       Mitigasi
  ---------------------------- ------------------------------------------------
  Kesalahan perhitungan stok   Validasi dan database transaction
  Duplikasi transaksi          Nomor transaksi unik
  Akses tidak sah              Authentication dan authorization
  Kehilangan data              Backup database
  Kesalahan input              Server-side validation
  Query lambat                 Index dan pagination
  Histori terhapus             Soft delete dan larangan hard delete transaksi
  Konflik stok bersamaan       Database locking dan transaksi atomik

------------------------------------------------------------------------

# 16. Project Deliverables

Output akhir project Gudangku:

1.  Source code aplikasi CodeIgniter 4.
2.  Database MySQL.
3.  Migration dan seeder.
4.  Sistem autentikasi.
5.  Sistem manajemen pengguna.
6.  Modul CRUD master data.
7.  Modul barang masuk.
8.  Modul barang keluar.
9.  Sistem monitoring stok.
10. Dashboard statistik.
11. Modul laporan.
12. Dokumentasi instalasi.
13. Dokumentasi penggunaan.
14. Dokumentasi database.
15. Test case dan hasil pengujian.
16. Repository GitHub.

------------------------------------------------------------------------

# 17. Project Success Definition

Project Gudangku dinyatakan selesai apabila:

-   Seluruh fitur dalam scope berhasil dikembangkan.
-   Semua modul dapat terhubung dengan database.
-   CRUD master data berjalan sesuai ketentuan.
-   Transaksi barang masuk dan keluar berjalan dengan benar.
-   Perhitungan stok otomatis dan akurat.
-   Role Admin dan Petugas berfungsi.
-   Laporan dapat dihasilkan.
-   Seluruh pengujian kritis berhasil.
-   Aplikasi dapat dijalankan secara lokal.
-   Dokumentasi teknis tersedia.

------------------------------------------------------------------------

# 18. Final Product Statement

Gudangku merupakan aplikasi Warehouse Management System berbasis web
yang dibangun menggunakan CodeIgniter 4 dan MySQL dengan pendekatan MVC.

Sistem difokuskan pada pengelolaan satu gudang dengan dua jenis
pengguna, yaitu Admin dan Petugas Gudang.

Fitur utama mencakup manajemen master data, transaksi barang masuk,
transaksi barang keluar, monitoring stok, riwayat pergerakan barang,
dashboard, dan laporan inventaris.

Pengembangan dilakukan secara bertahap dengan mengutamakan akurasi data,
keamanan sistem, kemudahan penggunaan, dan kemudahan pemeliharaan
aplikasi.

------------------------------------------------------------------------

# 19. Pemetaan 11 Ketentuan Tugas terhadap PRD & Status Verifikasi Source Code

> **Catatan:** Kolom *Status di PRD* mencerminkan kelengkapan spesifikasi pada `PRD_Gudangku_v1.1.md`, sedangkan *Status Implementasi* mencerminkan kondisi faktual source code dan pengujian yang dijalankan.

| No | Ketentuan Tugas | Referensi Bagian PRD v1.1 | Status di PRD | Status Implementasi (Source Code) |
|---|---|---|---|---|
| 1 | Login dan Logout | §5.1.A, FR-01, §8.1, AC-01 | Tercakup | Terimplementasi (`Auth.php`, `AuthFilter.php`, `auth/login.php`) |
| 2 | Create akun / registrasi akun | §5.1.C, FR-03 (oleh Admin via Manajemen User) | Tercakup | Terimplementasi (`Users.php::new/create`, tanpa public self-registration) |
| 3 | Data tersimpan di database lokal | §11, §12 (MySQL localhost) | Tercakup | Terimplementasi (13 tabel MySQL `gudangku` + Migrations & Seeders) |
| 4 | CRUD | §5.1.C–G, FR-03 s.d. FR-07, FR-10 | Tercakup | Terimplementasi (`Users`, `Categories`, `Units`, `Suppliers`, `Products`, `StockIn`, `StockOut`, `StockAdjustment`) |
| 5 | Pencarian (Search), Filter, dan Validasi | §5.1.C–K, FR-03 s.d. FR-11, NFR-02 | Tercakup | Terimplementasi di seluruh modul daftar & form (server-side validation + search/filter) |
| 6 | Penggunaan tipe data `int`, `string`, `const`, `array` | §12.1 Spesifikasi Tipe Data PHP | Tercakup | Terimplementasi (`InventoryConstants.php`, Models, `StockService.php`, `ReportService.php`, Controllers) |
| 7 | Error Validation | NFR-02, NFR-04, FR-03 s.d. FR-09 | Tercakup | Terimplementasi (CodeIgniter Validation + ringkasan error & pesan per field via `gk_field_error()`) |
| 8 | CLI | §12.2 Penggunaan CodeIgniter Spark CLI | Tercakup | Terverifikasi (`php spark`, `make:migration`, `migrate`, `migrate:status`, `routes`, `serve`) |
| 9 | Halaman Admin | §4.1, §4.3, §10.4 | Tercakup | Terimplementasi & diproteksi `RoleFilter` (`role:admin`) |
| 10 | Halaman User/Petugas | §4.2, §4.3, §10.4 | Tercakup | Terimplementasi (`petugas`: view master data, create/view transaksi, monitoring, laporan, profil; diblokir 403 dari fitur Admin) |
| 11 | Wajib menggunakan framework | §1.1, §12 (CodeIgniter 4 MVC) | Tercakup | Terimplementasi (CodeIgniter 4.7.7 MVC) |

------------------------------------------------------------------------

**END OF DOCUMENT --- PRD GUDANGKU v1.1**

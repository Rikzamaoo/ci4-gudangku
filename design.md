# DESIGN.md — Gudangku Warehouse Management System

> **Dokumen:** Spesifikasi Desain UI/UX, Design System, dan Site Map  
> **Produk:** Gudangku (Web-Based Inventory Management System)  
> **Stack:** CodeIgniter 4 (MVC) · Bootstrap 5 · Bootstrap Icons · Chart.js  
> **Referensi Visual:** Modern Minimalist Bento Dashboard (DealDeck-inspired) · Prinsip `design-taste-frontend`  
> **Klasifikasi:** `software` (Internal Web Application / SaaS-grade Operational Dashboard)

---

## 1. Design Direction & Principles

Gudangku mengadopsi pendekatan **Modern Minimalist Bento Dashboard** yang menggabungkan ketenangan visual, hierarki data yang tegas, dan efisiensi operasional gudang. Setiap layar dirancang agar Admin dan Petugas Gudang dapat membaca kondisi stok, mencatat transaksi masuk/keluar, serta menelusuri riwayat pergerakan barang tanpa distraksi visual.

### Prinsip Inti (`design-taste-frontend`)
1. **Satu Sistem, Nol Dekorasi Berlebihan:** Menggunakan satu keluarga kartu (`rounded-4` / `16px`), satu pasang gaya tombol, satu skala tipografi, dan tepi konten yang sejajar di seluruh halaman.
2. **Data Pertama, Angka Tabular:** Semua kuantitas stok, SKU, harga beli, dan metrik transaksi wajib menggunakan `font-variant-numeric: tabular-nums` agar kolom angka rata dan mudah dipindai.
3. **Hierarki Warna Terkendali (Anti-Violet):** Warna utama menggunakan **Cobalt Blue (`#3B4DF0`)** murni (bukan ungu/lavender) untuk elemen aktif dan kartu KPI utama, di atas kanvas **Cool Alabaster (`#F2F4F9`)** dan permukaan **Pure White (`#FFFFFF`)**.
4. **Copy Operasional yang Jelas:** Setiap heading menamai entitas/halaman secara langsung (mis. *Data Barang*, *Barang Masuk*), dan setiap tombol aksi utama memakai pola **kata kerja + objek** (mis. *Tambah Barang*, *Catat Barang Masuk*, *Export PDF*).
5. **Mikro-Interaksi Tenang:** Kartu yang dapat diklik terangkat `2px` saat hover, tombol merespons tekanan (`scale(0.98)`), dan seluruh transisi menghormati `prefers-reduced-motion`.

---

## 2. Design System Tokens

Token berikut diimplementasikan pada file `public/assets/css/gudangku-tokens.css` sebagai ekstensi `:root` di atas **Bootstrap 5**.

### 2.1 Color Palette

| Token CSS | Hex / Value | Penggunaan |
|---|---|---|
| `--gk-bg-canvas` | `#F2F4F9` | Latar belakang utama area konten (Cool Alabaster) |
| `--gk-surface` | `#FFFFFF` | Permukaan kartu, sidebar, topbar, tabel, dan modal |
| `--gk-surface-subtle` | `#F5F7FB` | Latar ikon box, header tabel, dan hover baris ringan |
| `--gk-surface-obsidian` | `#12151C` | Kartu aksi cepat sidebar, tooltip chart, tombol sekunder gelap |
| `--gk-primary` | `#3B4DF0` | Cobalt Blue — active nav pill, hero KPI card, primary CTA, bar chart utama |
| `--gk-primary-hover` | `#2E3ED9` | Hover state tombol & elemen interaktif primer |
| `--gk-primary-soft` | `#EBF0FF` | Tinted background badge/highlight primer |
| `--gk-text-primary` | `#141824` | Judul halaman, angka KPI, teks utama |
| `--gk-text-secondary` | `#646D82` | Label navigasi, subjudul, deskripsi sekunder |
| `--gk-text-muted` | `#8E96A8` | Label grup sidebar (`MENU`, `TRANSAKSI`), placeholder, timestamp |
| `--gk-border` | `#E6E9F2` | Garis tepi kartu, input, pemisah tabel |
| `--gk-success` | `#16A34A` | Teks/ikon status **Normal** & tren positif |
| `--gk-success-bg` | `#DCFCE7` | Pill badge stok Normal / persentase naik |
| `--gk-warning` | `#D97706` | Teks/ikon status **Low Stock** |
| `--gk-warning-bg` | `#FEF3C7` | Pill badge stok menipis |
| `--gk-danger` | `#EF4444` | Teks/ikon status **Out of Stock**, tren turun, aksi destruktif |
| `--gk-danger-bg` | `#FEE2E2` | Pill badge stok habis / error validasi |

> **Aturan Ketat Warna:** Dilarang menggunakan warna ungu/violet/lavender pada aksen, gradien, maupun latar belakang.

### 2.2 Typography

- **Font Family:** `'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif` (dimuat lokal/Google Fonts dengan fallback sistem).
- **Monospace (SKU & Nomor Transaksi):** `'JetBrains Mono', 'Fira Code', monospace` atau sans-serif dengan `tabular-nums`.

| Peran | Ukuran | Weight | Line Height | Catatan |
|---|---|---|---|---|
| Page Title (`h1`) | `24px` (`1.5rem`) | `700` | `1.25` | Tracking `-0.02em`, warna `--gk-text-primary` |
| Section / Card Title (`h2`/`h3`) | `16px` (`1rem`) | `600` | `1.35` | Tanpa dekorasi berlebihan |
| Hero KPI Value | `32px` (`2rem`) | `700` | `1.1` | Wajib `font-variant-numeric: tabular-nums` |
| Standard KPI Value | `28px` (`1.75rem`) | `700` | `1.15` | Wajib `font-variant-numeric: tabular-nums` |
| Body / Table Cell | `14px` (`0.875rem`) | `400` / `500` | `1.5` | Teks tabel, label form, isi deskripsi |
| Sidebar Group Label | `11px` (`0.6875rem`) | `600` | `1.2` | `text-transform: uppercase`, `letter-spacing: 0.08em` |
| Badge / Pill / Caption | `12px` (`0.75rem`) | `600` | `1.2` | Pill status stok & persentase |

### 2.3 Spacing, Radius & Elevation

- **Border Radius Scale (`soft`):**
  - App Shell / Outer Container (opsional pada viewport lebar): `24px`
  - Cards & Chart Containers: `18px` (`--gk-radius-card`)
  - Sidebar Active Pill & Obsidian Card: `14px`
  - Inputs, Selects, Buttons, Icon Boxes: `10px` (`--gk-radius-control`)
  - Status Badges & Trend Pills: `9999px` (full pill)
- **Elevation & Borders:**
  - Kartu menggunakan kombinasi border tipis `1px solid var(--gk-border)` dan bayangan sangat halus `0 2px 10px rgba(20, 24, 36, 0.03)`.
  - Kartu KPI Hero Cobalt Blue menggunakan shadow aksen `0 10px 24px -6px rgba(59, 77, 240, 0.35)`.
  - Active Sidebar Item menggunakan shadow `0 6px 16px -4px rgba(59, 77, 240, 0.38)`.
- **Grid & Gutter:**
  - Gap antar kartu bento: `20px` (`1.25rem`).
  - Padding internal kartu: `20px`–`24px`.

### 2.4 Motion & Interaction (Ringkas)

Prinsip animasi Gudangku adalah **Snappy & Purposeful** (`120ms–240ms`, hanya properti GPU `transform` dan `opacity`) agar antarmuka terasa responsif dan *satisfying* tanpa memperlambat input petugas gudang. Detail lengkap ada pada **Section 6 (Motion, Micro-Interactions & Loading States)**.

- **Card Hover (hanya kartu interaktif/link):** `transform: translateY(-2px); transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 180ms ease;`
- **Button Press:** `transform: scale(0.98)` pada `:active`.
- **Focus Ring (A11y):** `outline: 2px solid var(--gk-primary); outline-offset: 2px;` terlihat jelas pada navigasi keyboard (`Tab`).
- **Minimum Touch Target:** Semua tombol, link navigasi, dan kontrol aksi di luar teks berjalan minimal tinggi `44px` pada tablet/mobile.

---

## 3. Layout Architecture & App Shell

Mengacu pada struktur referensi visual dan **PRD Section 10.3**, seluruh halaman internal (setelah login) berada dalam satu **App Shell** yang konsisten.

```text
+-------------------------------------------------------------------+
| SIDEBAR (250px) | TOPBAR (72px): Page Title + Subtitle | Search, Bell, Profile |
|                 +-------------------------------------------------+
| - Brand Logo    | Breadcrumb (pada halaman non-dashboard)         |
| - MENU          |                                                 |
| - TRANSAKSI     | CONTENT AREA (Bento Grid / Data Table / Form)   |
| - MONITORING    |                                                 |
| - SISTEM        |                                                 |
|                 |                                                 |
| [Obsidian Card] |                                                 |
+-----------------+-------------------------------------------------+
```

### 3.1 Sidebar Navigation (`250px` fixed di desktop, Offcanvas drawer di `< 992px`)
- **Brand Header:** Ikon kubus/gudang geometris Cobalt Blue + teks **Gudangku** (`bold`, `18px`).
- **Grup Navigasi** (menyesuaikan role sesuai PRD Section 4.3):
  - `MENU`:
    - **Dashboard** (`/dashboard`) — `bi-house-door`
    - **Data Barang** (`/products`) — `bi-box-seam`
    - **Kategori** (`/categories`) — `bi-tags`
    - **Satuan** (`/units`) — `bi-rulers`
    - **Supplier** (`/suppliers`) — `bi-truck`
  - `TRANSAKSI`:
    - **Barang Masuk** (`/stock-in`) — `bi-box-arrow-in-down`
    - **Barang Keluar** (`/stock-out`) — `bi-box-arrow-up`
    - **Monitoring Stok** (`/stock-monitoring`) — `bi-activity`
    - **Riwayat Stok** (`/stock-history`) — `bi-clock-history`
  - `LAPORAN & SISTEM`:
    - **Laporan** (`/reports`) — `bi-file-earmark-bar-graph`
    - **Manajemen User** (`/users`) — `bi-people` *(Hanya tampil untuk Admin)*
    - **Profil Saya** (`/profile`) — `bi-person-circle`
- **Bottom Obsidian Card (`#12151C`):**
  - Mengadaptasi posisi kartu gelap di kiri bawah referensi desain menjadi **Quick Action / System Status Card** (bukan promo berbayar):
  - Menampilkan badge role aktif (`Admin` / `Petugas Gudang`), ringkasan jumlah barang berstatus *Low Stock / Out of Stock*, serta satu tombol CTA biru Cobalt **Catat Transaksi** atau **Cek Stok Minimum**.

### 3.2 Top Navigation Bar (`72px`)
- **Kiri:**
  - Judul Halaman dinamis (`h1`, mis. *Dashboard Inventaris*) + subjudul kontekstual atau tanggal hari ini (*Selasa, 15 Desember 2026*).
  - Tombol hamburger (`bi-list`) hanya muncul di breakpoint `< 992px`.
- **Kanan:**
  - **Quick Search Trigger** (`40px` circular button, `bi-search`) — membuka modal/bar pencarian cepat SKU atau nama barang.
  - **Notifikasi Stok Minimum** (`40px` circular button, `bi-bell`) dengan dot indikator merah jika ada barang *Low Stock* / *Out of Stock*; klik membuka dropdown daftar barang kritis.
  - **User Profile Pill:** Avatar inisial/foto (`38px` circle) + Nama Pengguna + Role (`Admin` / `Petugas Gudang`) + dropdown ke *Profil Saya* & *Logout*.

---

## 4. Component Specifications (Bootstrap 5 + Chart.js)

### 4.1 Dashboard Bento Grid (Mengacu Referensi Visual)
Tata letak Dashboard dibagi menjadi **Grid 12 Kolom** (8 kolom kiri + 4 kolom kanan pada desktop `>= 1200px`, stack penuh pada `< 992px`):

1. **Kolom Kiri (8 kolom):**
   - **2x2 KPI Cards Grid (`row g-3`):**
     - **Card 1 (Hero Cobalt Blue `#3B4DF0`):** *Total Stok Unit* — ikon putih rounded box di kiri atas, pill badge persentase/status di kanan atas, angka besar putih (`tabular-nums`), sublabel perbandingan (mis. *Seluruh barang aktif*).
     - **Card 2 (White Surface):** *Total Jenis Barang* — ikon di soft gray box, pill badge, angka besar gelap.
     - **Card 3 (White Surface):** *Barang Masuk (Bulan Ini)* — ikon `bi-box-arrow-in-down`, pill hijau `+12,4%`, total transaksi/unit masuk.
     - **Card 4 (White Surface):** *Barang Keluar (Bulan Ini)* — ikon `bi-box-arrow-up`, pill badge, total transaksi/unit keluar.
   - **Chart Card Utama — Pergerakan Transaksi (`Grafik Transaksi`):**
     - Mengadaptasi *Customer Habbits* dari referensi: Header dengan judul, subjudul, dan dropdown filter periode (`Tahun Ini`, `Bulan Ini`, `7 Hari Terakhir`).
     - **Grouped Pill-Bar Chart** (`borderRadius: 999` pada ujung atas bar):
       - Bar 1: **Barang Masuk** (`#3B4DF0` Cobalt Blue)
       - Bar 2: **Barang Keluar** (`#E2E6F0` Cool Slate Gray)
     - **Tooltip Obsidian:** Latar `#12151C`, teks putih, sudut membulat `12px`, menampilkan jumlah unit masuk dan keluar secara presisi.

2. **Kolom Kanan (4 kolom):**
   - **Card Atas — Statistik Status Stok (`Monitoring Ringkas`):**
     - Mengadaptasi *Product Statistic* dari referensi: Angka total SKU / kategori di kanan atas + **Concentric Radial Arc Chart** (3 busur: Cobalt Blue untuk *Normal*, Amber untuk *Low Stock*, Coral Red untuk *Out of Stock* di atas track abu-abu muda).
     - Di bawah chart: daftar 3 kategori teratas atau ringkasan 3 status stok (*Normal*, *Low Stock*, *Out of Stock*) lengkap dengan ikon, angka, dan pill persentase.
   - **Card Bawah — Daftar Stok Minimum & Aktivitas Terbaru:**
     - Mengadaptasi posisi kartu kanan bawah: Menampilkan daftar ringkas barang yang menyentuh batas minimum (*Low Stock* / *Out of Stock*) dengan tombol cepat ke halaman Monitoring Stok, atau tab toggle ringkas ke *Aktivitas Terbaru*.

### 4.2 Data Tables & CRUD Pages
- Dibungkus dalam **White Card** (`rounded-4`, padding `20px–24px`).
- **Toolbar Tabel:** Input search di kiri (`max-width: 300px`), filter dropdown (Kategori, Status Stok, Periode) di tengah/kanan, dan tombol aksi primer Cobalt Blue (`Tambah Barang`, `Buat Transaksi`) di kanan atas.
- **Styling Tabel:** Header `#F5F7FB` huruf uppercase `12px` muted, tanpa garis vertikal, hanya border horizontal tipis `#E6E9F2`, tinggi baris nyaman (`min-height: 52px`), hover baris `#FAFBFD`.
- **Stock Status Badges:**
  - `Normal`: background `--gk-success-bg`, teks `--gk-success`, dot indikator.
  - `Low Stock`: background `--gk-warning-bg`, teks `--gk-warning`.
  - `Out of Stock`: background `--gk-danger-bg`, teks `--gk-danger`.
- **Pagination:** Bootstrap pagination dengan gaya pill/rounded modern di kanan bawah, info *"Menampilkan 1–10 dari 124 data"* di kiri bawah.

### 4.3 Multi-Item Transaction Form (Barang Masuk & Barang Keluar)
- Layout **2-bagian** di dalam satu halaman bersih:
  1. **Header Transaksi (Card Atas):** Nomor Transaksi (auto-generated, read-only), Tanggal Transaksi, Supplier *(untuk Barang Masuk)* atau Tujuan Pengeluaran *(untuk Barang Keluar)*, dan Catatan.
  2. **Daftar Item Transaksi (Card Bawah):** Tabel dinamis baris item (Dropdown Pilih Barang dengan pencarian + info stok saat ini, Satuan otomatis, Input Kuantitas `> 0`, tombol Hapus Baris), tombol **+ Tambah Baris Barang**, dan tombol **Simpan & Posting Transaksi** (Cobalt Blue).
- **Validasi Real-time & Server-side:** Untuk *Barang Keluar*, sistem menampilkan stok tersedia secara jelas dan menolak kuantitas melebihi stok (`BR-04`).

### 4.4 Auth / Login Page (`/login`)
- **Split Centered Card** atau **Minimalist Centered Card** di atas kanvas `--gk-bg-canvas` (`#F2F4F9`):
  - Kartu putih `max-width: 420px`, radius `20px`, padding `36px`.
  - Logo Gudangku + judul singkat *"Masuk ke Gudangku"* + subjudul operasional.
  - Input Username/Email, Password (dengan toggle lihat sandi `bi-eye`), alert error inline jika kredensial salah, dan tombol penuh **Masuk** (`--gk-primary`).

---

## 5. Site Map & Information Architecture (dari `PRD_Gudangku_v1.0.md`)

Seluruh struktur halaman dan rute berikut diturunkan langsung dari **PRD Section 4.3 (Role Permission Matrix)**, **Section 5.1 (In Scope)**, **Section 8 (User Flow)**, dan **Section 10.4 (19 Main Pages)**.

### 5.1 Diagram Site Map

```mermaid
flowchart TD
    Root["/ (Entry Point)"] --> AuthCheck{"Sudah Login?"}
    AuthCheck -- "Belum" --> Login["/login (Halaman Login)"]
    AuthCheck -- "Sudah" --> Dashboard["/dashboard (Dashboard Inventaris)"]

    Login -- "Auth Sukses" --> Dashboard

    subgraph Shell ["App Shell (Auth Filter Active)"]
        Dashboard

        subgraph MasterData ["Master Data (Admin: Full | Petugas: View)"]
            Products["/products (Data Barang)"]
            ProductsCreate["/products/create (Tambah Barang - Admin)"]
            ProductsDetail["/products/:id (Detail Barang)"]
            ProductsEdit["/products/:id/edit (Edit Barang - Admin)"]
            Categories["/categories (Kategori)"]
            Units["/units (Satuan)"]
            Suppliers["/suppliers (Supplier)"]

            Products --> ProductsCreate
            Products --> ProductsDetail
            Products --> ProductsEdit
        end

        subgraph Transactions ["Transaksi & Stok (Admin: Full | Petugas: Create/View)"]
            StockIn["/stock-in (Daftar Barang Masuk)"]
            StockInCreate["/stock-in/create (Tambah Barang Masuk)"]
            StockInDetail["/stock-in/:id (Detail Barang Masuk)"]
            StockOut["/stock-out (Daftar Barang Keluar)"]
            StockOutCreate["/stock-out/create (Tambah Barang Keluar)"]
            StockOutDetail["/stock-out/:id (Detail Barang Keluar)"]
            StockMonitor["/stock-monitoring (Monitoring Stok)"]
            StockHistory["/stock-history (Riwayat Pergerakan Stok)"]
            StockAdjust["/stock-adjustments (Penyesuaian Stok - Admin Only)"]

            StockIn --> StockInCreate
            StockIn --> StockInDetail
            StockOut --> StockOutCreate
            StockOut --> StockOutDetail
        end

        subgraph Reporting ["Pelaporan (Admin: Full | Petugas: View)"]
            Reports["/reports (Pusat Laporan)"]
            ReportExport["/reports/export (Export PDF / Excel / Print)"]
            Reports --> ReportExport
        end

        subgraph SystemAccount ["Sistem & Akun"]
            Users["/users (User Management - Admin Only)"]
            Profile["/profile (Profil Saya - Own Profile)"]
            Logout["/logout (Akhiri Sesi)"]
        end
    end
```

### 5.2 Daftar Lengkap Halaman & Hak Akses (19 Halaman Utama + Pendukung)

| No | Halaman (PRD 10.4) | Route CI4 | Akses Admin | Akses Petugas | Komponen & Fitur Utama |
|---|---|---|---|---|---|
| 1 | **Login** | `GET/POST /login` | Publik (Guest) | Publik (Guest) | Form username/email & password, CSRF, redirect ke `/dashboard` |
| 2 | **Dashboard** | `GET /dashboard` | Full | View | 4 KPI Cards, Grafik Transaksi Masuk/Keluar, Statistik Stok Radial, Daftar Stok Minimum, Aktivitas Terbaru |
| 3 | **Data Barang** | `GET /products` | Full (CRUD) | View Only | Tabel barang, search SKU/nama, filter kategori & status stok, pagination |
| 4 | **Tambah Barang** | `GET/POST /products/create` | Full | No Access | Form SKU unik, nama, kategori, satuan, harga beli, stok awal/min, upload foto |
| — | *Edit Barang* | `GET/POST /products/{id}/edit` | Full | No Access | Edit atribut barang & status aktif (soft-disable jika punya histori) |
| 5 | **Detail Barang** | `GET /products/{id}` | Full | View | Foto barang, info SKU/harga/stok, status badge, histori pergerakan barang terkait |
| 6 | **Kategori** | `GET/POST /categories` | Full (CRUD) | View Only | Tabel kategori + modal Tambah/Edit; blokir hapus jika masih dipakai barang |
| 7 | **Satuan** | `GET/POST /units` | Full (CRUD) | View Only | Tabel satuan (kode & nama) + modal Tambah/Edit/Hapus |
| 8 | **Supplier** | `GET/POST /suppliers` | Full (CRUD) | View Only | Tabel supplier (kode, nama, kontak, telp, email, alamat) + modal/form CRUD & pencarian |
| 9 | **Barang Masuk** | `GET /stock-in` | Full | View & Create | Daftar transaksi masuk (no. transaksi, tanggal, supplier, total item, petugas) |
| 10 | **Tambah Barang Masuk** | `GET/POST /stock-in/create` | Full | Create | Pilih supplier, tanggal, catatan, input multi-item barang & qty (`> 0`), DB transaction |
| 11 | **Detail Barang Masuk** | `GET /stock-in/{id}` | Full (+ Reversal) | View | Header transaksi, daftar item masuk, audit info, tombol cetak / reversal (Admin) |
| 12 | **Barang Keluar** | `GET /stock-out` | Full | View & Create | Daftar transaksi keluar (no. transaksi, tanggal, tujuan, total item, petugas) |
| 13 | **Tambah Barang Keluar** | `GET/POST /stock-out/create` | Full | Create | Tujuan pengeluaran, tanggal, catatan, multi-item dengan validasi stok (`BR-04`) |
| 14 | **Detail Barang Keluar** | `GET /stock-out/{id}` | Full (+ Reversal) | View | Header transaksi, daftar item keluar, tujuan, audit info |
| 15 | **Monitoring Stok** | `GET /stock-monitoring` | Full | View | Daftar stok aktual vs stok minimum, filter status (*Normal*, *Low Stock*, *Out of Stock*) |
| 16 | **Riwayat Stok** | `GET /stock-history` | Full | View | Log `stock_movements` (tanggal, barang, jenis IN/OUT/ADJ, qty, stok sebelum/sesudah, user) |
| 17 | **Laporan** | `GET /reports` | Full | View | Tab/jenis laporan (Barang, Stok, Masuk, Keluar, Pergerakan), filter tanggal/kategori/barang, Export PDF, Excel, Print |
| 18 | **User Management** | `GET/POST /users` | Full (CRUD) | No Access | Kelola akun, role (`Admin`/`Petugas`), status aktif, reset password (proteksi Admin terakhir) |
| 19 | **Profile** | `GET/POST /profile` | Own Profile | Own Profile | Lihat profil, ubah nama/email, ganti password pribadi |
| — | *Stock Adjustment* | `GET/POST /stock-adjustments` | Full (jika aktif) | No Access | Prosedur khusus penyesuaian stok dengan catatan audit wajib |
| — | *Logout* | `POST /logout` | Authenticated | Authenticated | Hancurkan session & arahkan ke `/login` |

---

## 6. Motion, Micro-Interactions & Loading States

Di lingkungan gudang, petugas dan admin sering melakukan input berulang (pencatatan barang masuk/keluar, pencarian SKU, filter laporan). Karena itu, animasi harus **cepat (`<= 240ms`)**, **tidak memblokir interaksi**, dan **memberi umpan balik taktil** yang jelas.

### 6.1 Token Timing & Easing

```css
:root {
  --gk-ease-out: cubic-bezier(0.22, 1, 0.36, 1); /* Snappy deceleration */
  --gk-ease-press: cubic-bezier(0.4, 0, 0.2, 1);
  --gk-dur-fast: 120ms;   /* Button press, badge hover, input focus */
  --gk-dur-base: 180ms;   /* Card lift, sidebar link, table row hover */
  --gk-dur-modal: 220ms;  /* Modal, drawer, toast slide-in */
}
```

### 6.2 Katalog Animasi yang Diaplikasikan

| Kategori | Elemen Target | Perilaku Animasi | Tujuan Operasional |
|---|---|---|---|
| **Hover** | KPI Card (clickable), Quick Action Card | `translateY(-2px)` + shadow naik halus (`180ms`) | Menegaskan kartu dapat diklik tanpa efek *tilt* 3D yang mengganggu |
| **Hover** | Sidebar Nav Item (inactive) | Latar berubah ke `--gk-surface-subtle`, ikon geser `translateX(2px)` (`150ms`) | Umpan balik navigasi instan saat memilih modul |
| **Hover** | Table Row (`tr`) | Latar `#FAFBFD` instan (`120ms`); tombol aksi di ujung kanan muncul penuh (`opacity: 0.75 -> 1`) | Memudahkan pemindaian baris data stok yang padat |
| **Press / Click** | Primary, Secondary & Icon Buttons | `:active { transform: scale(0.98); }` (`100ms`) | Efek tekan taktil yang *satisfying* saat klik *Simpan* atau *Tambah Baris* |
| **Scroll Behavior** | Sticky Table Header & Topbar Shadow | `scroll-behavior: smooth` pada anchor; Topbar mendapat `box-shadow` tipis saat `scrollY > 8px` | Menjaga konteks judul & filter saat menggulir daftar barang panjang |
| **Scroll (Anti-Slop)** | Konten & Tabel Utama | **Tanpa** *scroll-reveal fade-in* per baris/kartu | Konten langsung terlihat saat halaman dibuka agar petugas tidak menunggu animasi |
| **Loading (Submit)** | Tombol Submit Form (`Simpan Transaksi`, `Login`) | Tombol menampilkan spinner `16px` + teks status (*Menyimpan...*), `disabled` otomatis | Mencegah *double-submit* pada transaksi stok (`BR-06`) |
| **Loading (Data/Filter)** | Tabel & Chart saat Fetch / Export | **Skeleton Shimmer** (`#EEF1F7` -> `#F8F9FC`, `1.2s linear infinite`) pada area tabel/chart | Menjaga layout tidak melompat (*zero CLS*) saat data dimuat |
| **Loading (Page Nav)** | Top Progress Bar (opsional `2px` di paling atas) | Garis Cobalt Blue tipis di puncak viewport saat perpindahan halaman/request lambat | Indikator progres ringan tanpa *fullscreen preloader* yang menghambat kerja |
| **Feedback & Alert** | Toast Notification & Validation Error | Slide-in dari kanan atas (`translateY(-8px) -> 0`, `220ms`); input error bergetar halus (`shake 240ms`) | Memberi sinyal keberhasilan transaksi atau penolakan stok kurang (`BR-04`) |
| **Dynamic Form** | Tambah/Hapus Baris Item (Barang Masuk/Keluar) | Baris baru masuk dengan `fade + slide 160ms`; baris dihapus dengan `opacity -> 0 (140ms)` | Membuat input multi-item terasa mulus dan terarah |
| **Chart Entrance** | Chart.js (Pill-Bar & Concentric Arc) | Animasi render awal `450ms` (`easeOutQuart`) **hanya sekali** saat load dashboard | Tampilan grafik *satisfying* tanpa menunda pembacaan angka KPI |

### 6.3 Contoh Implementasi CSS Ringkas (`gudangku-app.css`)

```css
/* Tactile button & card micro-interactions */
.gk-btn {
  transition: transform var(--gk-dur-fast) var(--gk-ease-press),
              background-color var(--gk-dur-fast) ease,
              box-shadow var(--gk-dur-fast) ease;
}
.gk-btn:active { transform: scale(0.98); }

.gk-card-interactive {
  transition: transform var(--gk-dur-base) var(--gk-ease-out),
              box-shadow var(--gk-dur-base) var(--gk-ease-out);
}
.gk-card-interactive:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px -6px rgba(20, 24, 36, 0.08);
}

/* Skeleton loading untuk tabel/chart */
.gk-skeleton {
  background: linear-gradient(90deg, #EEF1F7 25%, #F7F9FC 50%, #EEF1F7 75%);
  background-size: 200% 100%;
  animation: gk-shimmer 1.2s linear infinite;
  border-radius: 8px;
}
@keyframes gk-shimmer {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

/* Hormati preferensi aksesibilitas pengguna */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
}
```

### 6.4 Aturan Anti-Bloat (Menjaga Kecepatan Gudang)
- **Dilarang Full-Screen Splash / Preloader:** Aplikasi gudang harus langsung siap pakai begitu HTML dirender.
- **Dilarang Staggered Scroll-Reveal pada Tabel/List:** Semua baris tabel dan kartu langsung `opacity: 1` agar pemindaian data tetap instan.
- **Maksimal Durasi `250ms` untuk Interaksi UI:** Kecuali animasi awal Chart.js (`450ms`) dan skeleton shimmer, tidak ada transisi UI yang boleh melebihi `250ms`.

---

## 7. Struktur Implementasi CodeIgniter 4

Agar implementasi di `ci4-gudangku` tetap bersih dan modular sesuai pola MVC:

```text
app/
├── Filters/
│   ├── AuthFilter.php          # Proteksi halaman internal (FR-01)
│   └── RoleFilter.php          # Pembatasan route Admin vs Petugas (403 jika tidak berhak)
├── Views/
│   ├── layouts/
│   │   ├── app.php             # Master App Shell (Sidebar + Topbar + Content + Scripts)
│   │   ├── auth.php            # Layout khusus halaman Login
│   │   └── partials/
│   │       ├── sidebar.php     # Menu navigasi dinamis berdasarkan session role
│   │       ├── topbar.php      # Page title, search trigger, notif bell, profile dropdown
│   │       └── alerts.php      # Toast / Flashdata notification (success, warning, danger)
│   ├── auth/login.php
│   ├── dashboard/index.php
│   ├── products/{index,create,edit,detail}.php
│   ├── categories/index.php
│   ├── units/index.php
│   ├── suppliers/index.php
│   ├── stock_in/{index,create,detail}.php
│   ├── stock_out/{index,create,detail}.php
│   ├── stock/{monitoring,history,adjustment}.php
│   ├── reports/index.php
│   ├── users/index.php
│   └── profile/index.php
public/
└── assets/
    ├── css/
    │   ├── gudangku-tokens.css # Variabel warna, radius, tipografi
    │   └── gudangku-app.css    # Override Bootstrap 5, sidebar, bento cards, tabel
    └── js/
        ├── gudangku-ui.js      # Sidebar mobile toggle, search modal, tooltip init
        └── dashboard-charts.js # Konfigurasi Chart.js (Pill-Bar & Concentric Radial Arc)
```

---

## 8. Checklist Kualitas UI/UX Sebelum Rilis

- [ ] **Kontras & Warna:** Tidak ada warna ungu/lavender; teks di atas Cobalt Blue (`#3B4DF0`) dan Obsidian (`#12151C`) memiliki kontras WCAG AA (`>= 4.5:1`).
- [ ] **Tabular Numbers:** Semua kolom jumlah stok, harga, dan KPI menggunakan `tabular-nums`.
- [ ] **Motion & Performa:** Animasi hover/press berjalan di `120ms–240ms`, tidak ada *fullscreen preloader*, tombol submit terkunci saat loading (anti *double-submit*), dan `prefers-reduced-motion` aktif.
- [ ] **Responsivitas:** Teruji pada lebar `1440px` (desktop), `1024px` (laptop), `768px` (tablet — sidebar menjadi offcanvas), dan `390px` (mobile — 1 kolom tanpa horizontal scroll pada body; tabel dibungkus `.table-responsive`).
- [ ] **Aksesibilitas:** Setiap tombol ikon memiliki `aria-label`, setiap input memiliki `<label>` yang terlihat, dan navigasi keyboard (`Tab`) menampilkan focus ring yang jelas.
- [ ] **Role Consistency:** Menu *User Management* dan tombol *Tambah/Edit/Hapus* master data tersembunyi di UI sekaligus terblokir di `RoleFilter.php` untuk role Petugas Gudang.

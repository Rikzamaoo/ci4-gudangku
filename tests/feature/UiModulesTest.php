<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class UiModulesTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();

        $db  = \Config\Database::connect('tests');
        $now = date('Y-m-d H:i:s');

        $db->query('CREATE TABLE IF NOT EXISTS db_roles (id INTEGER PRIMARY KEY AUTOINCREMENT, name VARCHAR(50), description TEXT, created_at DATETIME, updated_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_users (id INTEGER PRIMARY KEY AUTOINCREMENT, role_id INTEGER, name VARCHAR(100), username VARCHAR(50), email VARCHAR(100), password_hash VARCHAR(255), is_active INTEGER DEFAULT 1, last_login_at DATETIME, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_categories (id INTEGER PRIMARY KEY AUTOINCREMENT, code VARCHAR(20), name VARCHAR(100), description TEXT, is_active INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_units (id INTEGER PRIMARY KEY AUTOINCREMENT, code VARCHAR(20), name VARCHAR(100), is_active INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_suppliers (id INTEGER PRIMARY KEY AUTOINCREMENT, code VARCHAR(30), name VARCHAR(150), contact_name VARCHAR(100), phone VARCHAR(30), email VARCHAR(100), address TEXT, notes TEXT, is_active INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_products (id INTEGER PRIMARY KEY AUTOINCREMENT, code VARCHAR(50), name VARCHAR(150), category_id INTEGER, unit_id INTEGER, purchase_price DECIMAL(15,2) DEFAULT 0, stock INTEGER DEFAULT 0, stock_minimum INTEGER DEFAULT 0, description TEXT, photo VARCHAR(255), is_active INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_stock_ins (id INTEGER PRIMARY KEY AUTOINCREMENT, transaction_number VARCHAR(30), type VARCHAR(30), supplier_id INTEGER, transaction_date DATE, notes TEXT, user_id INTEGER, status VARCHAR(20), reversal_of_id INTEGER, created_at DATETIME, updated_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_stock_in_items (id INTEGER PRIMARY KEY AUTOINCREMENT, stock_in_id INTEGER, product_id INTEGER, quantity INTEGER, purchase_price DECIMAL(15,2) DEFAULT 0, created_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_stock_outs (id INTEGER PRIMARY KEY AUTOINCREMENT, transaction_number VARCHAR(30), destination VARCHAR(150), transaction_date DATE, notes TEXT, user_id INTEGER, status VARCHAR(20), reversal_of_id INTEGER, created_at DATETIME, updated_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_stock_out_items (id INTEGER PRIMARY KEY AUTOINCREMENT, stock_out_id INTEGER, product_id INTEGER, quantity INTEGER, created_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_stock_movements (id INTEGER PRIMARY KEY AUTOINCREMENT, product_id INTEGER, movement_type VARCHAR(30), quantity INTEGER, balance_after INTEGER, reference_type VARCHAR(50), reference_id INTEGER, user_id INTEGER, notes VARCHAR(255), created_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_reversals (id INTEGER PRIMARY KEY AUTOINCREMENT, original_type VARCHAR(30), original_id INTEGER, reason TEXT, user_id INTEGER, created_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_stock_adjustments (id INTEGER PRIMARY KEY AUTOINCREMENT, adjustment_number VARCHAR(30), product_id INTEGER, adjustment_date DATE, system_stock INTEGER, actual_stock INTEGER, difference INTEGER, reason TEXT, user_id INTEGER, created_at DATETIME, updated_at DATETIME)');
        $db->resetDataCache();

        foreach (['stock_adjustments', 'reversals', 'stock_movements', 'stock_out_items', 'stock_outs', 'stock_in_items', 'stock_ins', 'products', 'suppliers', 'units', 'categories', 'users', 'roles'] as $tbl) {
            $db->table($tbl)->truncate();
        }
        $db->query("DELETE FROM sqlite_sequence WHERE name IN ('db_roles','db_users','db_categories','db_units','db_suppliers','db_products','db_stock_ins','db_stock_in_items','db_stock_outs','db_stock_out_items','db_stock_movements','db_reversals','db_stock_adjustments')");

        $db->table('roles')->insertBatch([
            ['name' => 'admin', 'description' => 'Administrator penuh', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'petugas', 'description' => 'Petugas gudang', 'created_at' => $now, 'updated_at' => $now],
        ]);
        $db->table('users')->insertBatch([
            ['role_id' => 1, 'name' => 'Administrator', 'username' => 'admin', 'email' => 'admin@gudangku.local', 'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT), 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => 2, 'name' => 'Petugas Gudang', 'username' => 'petugas', 'email' => 'petugas@gudangku.local', 'password_hash' => password_hash('Petugas123!', PASSWORD_DEFAULT), 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
        $db->table('categories')->insert(['code' => 'KAT-01', 'name' => 'Elektronik', 'description' => 'Perangkat elektronik gudang', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('units')->insert(['code' => 'PCS', 'name' => 'Pieces', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('suppliers')->insert(['code' => 'SUP-01', 'name' => 'PT Sumber Makmur', 'contact_name' => 'Budi Santoso', 'phone' => '08123456789', 'email' => 'sales@sumbermakmur.id', 'address' => 'Jl. Industri No. 12', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('products')->insertBatch([
            ['code' => 'BRG-001', 'name' => 'Scanner Barcode', 'category_id' => 1, 'unit_id' => 1, 'purchase_price' => 450000, 'stock' => 20, 'stock_minimum' => 5, 'description' => 'Scanner USB', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'BRG-002', 'name' => 'Kertas Thermal', 'category_id' => 1, 'unit_id' => 1, 'purchase_price' => 120000, 'stock' => 3, 'stock_minimum' => 10, 'description' => 'Roll 80mm', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'BRG-003', 'name' => 'Printer Label', 'category_id' => 1, 'unit_id' => 1, 'purchase_price' => 950000, 'stock' => 0, 'stock_minimum' => 3, 'description' => 'Printer resi', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    private function adminSession(): array
    {
        return ['user_id' => 1, 'username' => 'admin', 'name' => 'Administrator', 'role_id' => 1, 'role' => 'admin'];
    }

    private function petugasSession(): array
    {
        return ['user_id' => 2, 'username' => 'petugas', 'name' => 'Petugas Gudang', 'role_id' => 2, 'role' => 'petugas'];
    }

    public function testLoginPageRendersDesignSystem(): void
    {
        $result = $this->get('/login');
        $result->assertOK();
        $result->assertSee('Masuk ke Gudangku');
        $result->assertSee('gudangku-logo.svg');
        $result->assertSee('gudangku-favicon-32.png');
        $result->assertSee('favicon.ico');
        $result->assertSee('gudangku-tokens.css');
        $result->assertSee('gudangku-app.css');
        $result->assertSee('gk-btn gk-btn-primary');
    }

    public function testAdminMasterAndImplementedRoutesRenderConsistentUi(): void
    {
        $pages = [
            ['/products', 'Data Produk', 'BRG-001'],
            ['/products/show/1', 'Detail Produk', 'BRG-001'],
            ['/products?stock_status=low', 'Data Produk', 'BRG-002'],
            ['/products?stock_status=out', 'Data Produk', 'BRG-003'],
            ['/products?search=TIDAKADA', 'Produk tidak ditemukan', 'Reset Filter'],
            ['/products/new', 'Tambah Produk', 'Simpan Produk'],
            ['/products/edit/1', 'Edit Produk', 'Simpan Perubahan'],
            ['/categories', 'Data Kategori', 'KAT-01'],
            ['/categories/new', 'Tambah Kategori', 'Simpan Kategori'],
            ['/categories/edit/1', 'Edit Kategori', 'Simpan Perubahan'],
            ['/units', 'Data Satuan', 'PCS'],
            ['/units/new', 'Tambah Satuan', 'Simpan Satuan'],
            ['/units/edit/1', 'Edit Satuan', 'Simpan Perubahan'],
            ['/suppliers', 'Data Supplier', 'SUP-01'],
            ['/suppliers/new', 'Tambah Supplier', 'Simpan Supplier'],
            ['/suppliers/edit/1', 'Edit Supplier', 'Simpan Perubahan'],
            ['/stock-in', 'Barang Masuk', 'Catat Barang Masuk'],
            ['/stock-in/new', 'Catat Barang Masuk', 'Daftar Barang Masuk'],
            ['/stock-out', 'Barang Keluar', 'Catat Barang Keluar'],
            ['/stock-out/new', 'Catat Barang Keluar', 'Daftar Barang Keluar'],
            ['/stock', 'Monitoring Stok', 'BRG-001'],
            ['/stock/history', 'Riwayat Pergerakan Stok', 'Monitoring Stok'],
            ['/stock/adjustments', 'Penyesuaian Stok', 'Buat Penyesuaian Stok'],
            ['/reports', 'Laporan Inventaris', 'Export Excel'],
            ['/users', 'Manajemen User', 'admin@gudangku.local'],
            ['/users/new', 'Tambah Pengguna', 'Buat Akun User'],
            ['/profile', 'Profil Saya', 'Simpan Profil'],
        ];

        foreach ($pages as [$uri, $expectedHeading, $expectedBody]) {
            $result = $this->withSession($this->adminSession())->get($uri);
            $result->assertOK();
            $result->assertSee($expectedHeading);
            $result->assertSee($expectedBody);
            $result->assertSee('gk-card');
            $result->assertSee('gkConfirmModal');
            $result->assertDontSee('return confirm(');
            $result->assertDontSee('shadow-sm');
        }
    }

    public function testPetugasPermissionsAnd403Page(): void
    {
        $products = $this->withSession($this->petugasSession())->get('/products');
        $products->assertOK();
        $products->assertSee('BRG-001');
        $products->assertDontSee('Tambah Produk');

        // Petugas CAN access transactions, monitoring, history, reports, profile
        foreach (['/stock-in', '/stock-out', '/stock', '/stock/history', '/reports', '/profile'] as $allowed) {
            $res = $this->withSession($this->petugasSession())->get($allowed);
            $res->assertOK();
        }

        // Petugas CANNOT access Admin routes
        foreach (['/products/new', '/categories/new', '/units/new', '/suppliers/new', '/users', '/users/new', '/stock/adjustments'] as $restricted) {
            $res = $this->withSession($this->petugasSession())->get($restricted);
            $res->assertStatus(403);
            $res->assertSee('403');
        }
    }

    public function testCrudLifecycleWorks(): void
    {
        $csrf       = bin2hex(random_bytes(16));
        $cookieName = config('Security')->cookieName;
        $_COOKIE[$cookieName] = $csrf;
        service('superglobals')->setCookie($cookieName, $csrf);
        \Config\Services::resetSingle('security');

        $create = $this->withSession($this->adminSession())
            ->post('/categories/create', [
                csrf_token()  => $csrf,
                'code'        => 'KAT-TEST',
                'name'        => 'Kategori Uji',
                'description' => 'Testing CRUD',
                'is_active'   => '1',
            ]);
        $create->assertRedirectTo(site_url('/categories'));

        $list = $this->withSession($this->adminSession())->get('/categories');
        $list->assertOK();
        $list->assertSee('KAT-TEST');
        $list->assertSee('Kategori Uji');
    }
}

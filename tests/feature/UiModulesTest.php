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

        $db = \Config\Database::connect('tests');
        $now = date('Y-m-d H:i:s');

        $db->query('CREATE TABLE IF NOT EXISTS db_roles (id INTEGER PRIMARY KEY AUTOINCREMENT, name VARCHAR(50), description TEXT, created_at DATETIME, updated_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_users (id INTEGER PRIMARY KEY AUTOINCREMENT, role_id INTEGER, name VARCHAR(100), username VARCHAR(50), email VARCHAR(100), password_hash VARCHAR(255), is_active INTEGER DEFAULT 1, last_login_at DATETIME, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_categories (id INTEGER PRIMARY KEY AUTOINCREMENT, code VARCHAR(20), name VARCHAR(100), description TEXT, is_active INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_units (id INTEGER PRIMARY KEY AUTOINCREMENT, code VARCHAR(20), name VARCHAR(100), is_active INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_suppliers (id INTEGER PRIMARY KEY AUTOINCREMENT, code VARCHAR(30), name VARCHAR(150), contact_name VARCHAR(100), phone VARCHAR(30), email VARCHAR(100), address TEXT, notes TEXT, is_active INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');
        $db->query('CREATE TABLE IF NOT EXISTS db_products (id INTEGER PRIMARY KEY AUTOINCREMENT, code VARCHAR(50), name VARCHAR(150), category_id INTEGER, unit_id INTEGER, purchase_price DECIMAL(15,2) DEFAULT 0, stock INTEGER DEFAULT 0, stock_minimum INTEGER DEFAULT 0, description TEXT, photo VARCHAR(255), is_active INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, deleted_at DATETIME)');

        $db->table('categories')->truncate();
        $db->table('units')->truncate();
        $db->table('suppliers')->truncate();
        $db->table('products')->truncate();
        $db->query("DELETE FROM sqlite_sequence WHERE name IN ('db_categories', 'db_units', 'db_suppliers', 'db_products')");

        $db->table('categories')->insert([
            'code'        => 'KAT-01',
            'name'        => 'Elektronik',
            'description' => 'Perangkat elektronik gudang',
            'is_active'   => 1,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        $db->table('units')->insert([
            'code'       => 'PCS',
            'name'       => 'Pieces',
            'is_active'  => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $db->table('suppliers')->insert([
            'code'         => 'SUP-01',
            'name'         => 'PT Sumber Makmur',
            'contact_name' => 'Budi Santoso',
            'phone'        => '08123456789',
            'email'        => 'sales@sumbermakmur.id',
            'address'      => 'Jl. Industri No. 12',
            'is_active'    => 1,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        $db->table('products')->insertBatch([
            [
                'code'           => 'BRG-001',
                'name'           => 'Scanner Barcode',
                'category_id'    => 1,
                'unit_id'        => 1,
                'purchase_price' => 450000,
                'stock'          => 20,
                'stock_minimum'  => 5,
                'description'    => 'Scanner USB',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'code'           => 'BRG-002',
                'name'           => 'Kertas Thermal',
                'category_id'    => 1,
                'unit_id'        => 1,
                'purchase_price' => 120000,
                'stock'          => 3,
                'stock_minimum'  => 10,
                'description'    => 'Roll 80mm',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'code'           => 'BRG-003',
                'name'           => 'Printer Label',
                'category_id'    => 1,
                'unit_id'        => 1,
                'purchase_price' => 950000,
                'stock'          => 0,
                'stock_minimum'  => 3,
                'description'    => 'Printer resi',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);
    }

    private function adminSession(): array
    {
        return [
            'user_id'  => 1,
            'username' => 'admin',
            'name'     => 'Administrator',
            'role_id'  => 1,
            'role'     => 'admin',
        ];
    }

    private function petugasSession(): array
    {
        return [
            'user_id'  => 2,
            'username' => 'petugas',
            'name'     => 'Petugas Gudang',
            'role_id'  => 2,
            'role'     => 'petugas',
        ];
    }

    public function testLoginPageRendersDesignSystem(): void
    {
        $result = $this->get('/login');
        $result->assertOK();
        $result->assertSee('Masuk ke Gudangku');
        $result->assertSee('gudangku-tokens.css');
        $result->assertSee('gudangku-app.css');
        $result->assertSee('gk-btn gk-btn-primary');
    }

    public function testAdminMasterAndComingSoonRoutesRenderConsistentUi(): void
    {
        $pages = [
            ['/products', 'Data Produk', 'BRG-001'],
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
            ['/stock-in', 'Barang Masuk', 'Cakupan Fitur'],
            ['/stock-out', 'Barang Keluar', 'Cakupan Fitur'],
            ['/stock', 'Monitoring Stok', 'Cakupan Fitur'],
            ['/reports', 'Laporan Inventaris', 'Cakupan Fitur'],
            ['/users', 'Manajemen User', 'Cakupan Fitur'],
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

        foreach (['/products/new', '/categories/new', '/units/new', '/suppliers/new', '/users'] as $restricted) {
            $res = $this->withSession($this->petugasSession())->get($restricted);
            $res->assertStatus(403);
            $res->assertSee('403');
        }
    }

    public function testCrudLifecycleWorks(): void
    {
        $create = $this->withSession($this->adminSession())->post('/categories/create', [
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

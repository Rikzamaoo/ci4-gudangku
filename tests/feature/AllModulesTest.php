<?php

use App\Services\StockService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AllModulesTest extends CIUnitTestCase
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
        $db->table('categories')->insert(['code' => 'KAT-01', 'name' => 'Elektronik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('units')->insert(['code' => 'PCS', 'name' => 'Pieces', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('suppliers')->insert(['code' => 'SUP-01', 'name' => 'PT Sumber Makmur', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('products')->insertBatch([
            ['code' => 'BRG-001', 'name' => 'Scanner Barcode', 'category_id' => 1, 'unit_id' => 1, 'purchase_price' => 450000, 'stock' => 10, 'stock_minimum' => 5, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'BRG-002', 'name' => 'Kertas Thermal', 'category_id' => 1, 'unit_id' => 1, 'purchase_price' => 120000, 'stock' => 4, 'stock_minimum' => 10, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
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

    private function postWithCsrf(array $session, string $uri, array $data = [])
    {
        $csrf       = bin2hex(random_bytes(16));
        $cookieName = config('Security')->cookieName;
        $_COOKIE[$cookieName] = $csrf;
        service('superglobals')->setCookie($cookieName, $csrf);
        \Config\Services::resetSingle('security');
        $data[csrf_token()] = $csrf;

        return $this->withSession($session)->post($uri, $data);
    }

    public function testUserManagementCrudAndLastAdminProtection(): void
    {
        $db = \Config\Database::connect('tests');

        // Create new petugas user
        $res = $this->postWithCsrf($this->adminSession(), '/users/create', [
            'name'             => 'Siti Operator',
            'username'         => 'siti_ops',
            'email'            => 'siti@gudangku.local',
            'role_id'          => '2',
            'password'         => 'Rahasia123',
            'password_confirm' => 'Rahasia123',
            'is_active'        => '1',
        ]);
        $res->assertRedirectTo(site_url('/users'));

        $created = $db->table('users')->where('username', 'siti_ops')->get()->getRowArray();
        $this->assertNotNull($created);
        $this->assertTrue(password_verify('Rahasia123', $created['password_hash']));
        $this->assertNotSame('Rahasia123', $created['password_hash']);

        // Duplicate username/email rejected
        $dup = $this->postWithCsrf($this->adminSession(), '/users/create', [
            'name'             => 'Duplikat',
            'username'         => 'siti_ops',
            'email'            => 'siti@gudangku.local',
            'role_id'          => '2',
            'password'         => 'Rahasia123',
            'password_confirm' => 'Rahasia123',
        ]);
        $dup->assertRedirect();

        // Protect last active admin from deactivation
        $lastAdminToggle = $this->postWithCsrf($this->adminSession(), '/users/toggle-status/1');
        $lastAdminToggle->assertRedirect();
        $adminRow = $db->table('users')->where('id', 1)->get()->getRowArray();
        $this->assertSame(1, (int) $adminRow['is_active']);

        // Edit user excluding self from unique check
        $edit = $this->postWithCsrf($this->adminSession(), '/users/update/' . $created['id'], [
            'name'      => 'Siti Updated',
            'username'  => 'siti_ops',
            'email'     => 'siti@gudangku.local',
            'role_id'   => '2',
            'is_active' => '1',
        ]);
        $edit->assertRedirectTo(site_url('/users'));
        $updated = $db->table('users')->where('id', $created['id'])->get()->getRowArray();
        $this->assertSame('Siti Updated', $updated['name']);
    }

    public function testStockInCreatesAtomicStockAndMovementAndReversesCleanly(): void
    {
        $db = \Config\Database::connect('tests');

        // Post Stock In with submission_token
        $token = 'tok_in_123';
        $res   = $this->postWithCsrf(array_merge($this->petugasSession(), ['stock_in_token' => $token]), '/stock-in/create', [
            'submission_token' => $token,
            'supplier_id'      => '1',
            'transaction_date' => '2026-12-20',
            'notes'            => 'Restock Desember',
            'product_id'       => ['1', '2'],
            'quantity'         => ['5', '6'],
            'purchase_price'   => ['450000', '120000'],
        ]);
        $res->assertRedirect();

        $p1 = $db->table('products')->where('id', 1)->get()->getRowArray();
        $p2 = $db->table('products')->where('id', 2)->get()->getRowArray();
        $this->assertSame(15, (int) $p1['stock']);
        $this->assertSame(10, (int) $p2['stock']);

        $movements = $db->table('stock_movements')->where('reference_type', 'stock_in')->get()->getResultArray();
        $this->assertCount(2, $movements);

        // Duplicate submission with consumed token should be rejected
        $dup = $this->postWithCsrf($this->petugasSession(), '/stock-in/create', [
            'submission_token' => $token,
            'supplier_id'      => '1',
            'transaction_date' => '2026-12-20',
            'product_id'       => ['1'],
            'quantity'         => ['5'],
            'purchase_price'   => ['450000'],
        ]);
        $dup->assertRedirectTo(site_url('/stock-in'));

        // Reversal by Admin reduces stock back and writes reversal record
        $tx  = $db->table('stock_ins')->orderBy('id', 'DESC')->get()->getRowArray();
        $rev = $this->postWithCsrf($this->adminSession(), '/stock-in/reverse/' . $tx['id'], [
            'reason' => 'Salah input surat jalan',
        ]);
        $rev->assertRedirectTo(site_url('/stock-in/show/' . $tx['id']));

        $p1After = $db->table('products')->where('id', 1)->get()->getRowArray();
        $this->assertSame(10, (int) $p1After['stock']);
        $txAfter = $db->table('stock_ins')->where('id', $tx['id'])->get()->getRowArray();
        $this->assertSame('reversed', $txAfter['status']);
    }

    public function testStockOutValidatesInsufficientStockAndPreventsNegative(): void
    {
        $db = \Config\Database::connect('tests');

        // Attempt to take 99 units of product 1 (only 10 available) -> must fail atomically
        $token = 'tok_out_fail';
        $fail  = $this->postWithCsrf(array_merge($this->petugasSession(), ['stock_out_token' => $token]), '/stock-out/create', [
            'submission_token' => $token,
            'destination'      => 'Divisi Packing',
            'transaction_date' => '2026-12-20',
            'product_id'       => ['2', '1'],
            'quantity'         => ['1', '99'],
        ]);
        $fail->assertRedirect();

        // Neither product 2 nor product 1 should change
        $p1 = $db->table('products')->where('id', 1)->get()->getRowArray();
        $p2 = $db->table('products')->where('id', 2)->get()->getRowArray();
        $this->assertSame(10, (int) $p1['stock']);
        $this->assertSame(4, (int) $p2['stock']);
        $this->assertSame(0, (int) $db->table('stock_outs')->countAllResults());

        // Valid Stock Out
        $ok = $this->postWithCsrf(array_merge($this->petugasSession(), ['stock_out_token' => 'tok_out_ok']), '/stock-out/create', [
            'submission_token' => 'tok_out_ok',
            'destination'      => 'Divisi Packing',
            'transaction_date' => '2026-12-20',
            'product_id'       => ['1'],
            'quantity'         => ['4'],
        ]);
        $ok->assertRedirect();
        $p1After = $db->table('products')->where('id', 1)->get()->getRowArray();
        $this->assertSame(6, (int) $p1After['stock']);

        // Stock Adjustment by Admin
        $adj = $this->postWithCsrf($this->adminSession(), '/stock/adjustments/create', [
            'product_id'      => '1',
            'actual_stock'    => '8',
            'adjustment_date' => '2026-12-20',
            'reason'          => 'Stok opname harian',
        ]);
        $adj->assertRedirectTo(site_url('/stock/adjustments'));
        $p1Adj = $db->table('products')->where('id', 1)->get()->getRowArray();
        $this->assertSame(8, (int) $p1Adj['stock']);
    }

    public function testReportsAndBinaryExportsWork(): void
    {
        $service = new StockService(\Config\Database::connect('tests'));
        $service->createStockIn([
            'supplier_id'      => 1,
            'transaction_date' => '2026-12-20',
            'notes'            => 'Uji laporan',
        ], [['product_id' => 1, 'quantity' => 5, 'purchase_price' => 450000]], 1);

        foreach (['products', 'stock', 'stock_in', 'stock_out', 'movements'] as $type) {
            $res = $this->withSession($this->petugasSession())->get('/reports?type=' . $type);
            $res->assertOK();
        }

        $print = $this->withSession($this->petugasSession())->get('/reports/print?type=stock');
        $print->assertOK();
        $print->assertSee('Laporan Stok Terkini');

        $pdf = $this->withSession($this->petugasSession())->get('/reports/export-pdf?type=stock');
        $pdf->assertOK();
        $this->assertStringStartsWith('%PDF-', $pdf->response()->getBody());

        $xlsx = $this->withSession($this->petugasSession())->get('/reports/export-excel?type=stock_in');
        $xlsx->assertOK();
        $this->assertStringStartsWith('PK', $xlsx->response()->getBody());
    }
}

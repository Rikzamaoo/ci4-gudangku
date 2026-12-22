<?php

use App\Commands\ReportExportCommand;
use App\Commands\StockAuditCommand;
use App\Commands\StockLowCommand;
use App\Commands\StockSummaryCommand;
use App\Commands\UserResetPasswordCommand;
use App\Services\StockService;
use CodeIgniter\CLI\Commands;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CliCommandsTest extends CIUnitTestCase
{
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
            ['name' => 'admin', 'description' => 'Administrator', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'petugas', 'description' => 'Petugas', 'created_at' => $now, 'updated_at' => $now],
        ]);
        $db->table('users')->insert([
            'role_id'       => 1,
            'name'          => 'Administrator',
            'username'      => 'admin',
            'email'         => 'admin@gudangku.local',
            'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'is_active'     => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $db->table('categories')->insert(['code' => 'KAT-01', 'name' => 'Elektronik', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('units')->insert(['code' => 'PCS', 'name' => 'Pieces', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('suppliers')->insert(['code' => 'SUP-01', 'name' => 'PT Sumber Makmur', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $db->table('products')->insertBatch([
            ['code' => 'BRG-001', 'name' => 'Scanner', 'category_id' => 1, 'unit_id' => 1, 'purchase_price' => 500000, 'stock' => 0, 'stock_minimum' => 5, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'BRG-002', 'name' => 'Label', 'category_id' => 1, 'unit_id' => 1, 'purchase_price' => 50000, 'stock' => 0, 'stock_minimum' => 10, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $stockService = new StockService($db);
        $stockService->createStockIn(
            ['supplier_id' => 1, 'transaction_date' => date('Y-m-d'), 'notes' => 'Seed CLI test'],
            [['product_id' => 1, 'quantity' => 10, 'purchase_price' => 500000]],
            1
        );
    }

    private function runCmd(string $class, array $params = [], array $argv = []): int
    {
        $prevArgv         = $_SERVER['argv'] ?? [];
        $_SERVER['argv']  = array_merge(['spark', 'cmd'], $argv);
        $logger           = service('logger');
        $commands         = new Commands();
        $cmd              = new $class($logger, $commands);

        try {
            ob_start();
            $code = $cmd->run($params);
            ob_end_clean();

            return (int) $code;
        } finally {
            $_SERVER['argv'] = $prevArgv;
        }
    }

    public function testStockLowSummaryAndAuditCommands(): void
    {
        $this->assertSame(EXIT_SUCCESS, $this->runCmd(StockLowCommand::class));
        $this->assertSame(EXIT_SUCCESS, $this->runCmd(StockLowCommand::class, [], ['--status=out']));
        $this->assertSame(EXIT_ERROR, $this->runCmd(StockLowCommand::class, [], ['--status=invalid']));

        $this->assertSame(EXIT_SUCCESS, $this->runCmd(StockSummaryCommand::class, [], ['--days=7']));
        $this->assertSame(EXIT_ERROR, $this->runCmd(StockSummaryCommand::class, [], ['--days=0']));

        // Ledger and product stock match -> EXIT_SUCCESS
        $this->assertSame(EXIT_SUCCESS, $this->runCmd(StockAuditCommand::class));

        // Corrupt product stock -> audit must detect anomaly and return EXIT_ERROR
        $db = \Config\Database::connect('tests');
        $db->table('products')->where('id', 1)->update(['stock' => 999]);
        $this->assertSame(EXIT_ERROR, $this->runCmd(StockAuditCommand::class));
    }

    public function testReportExportAndUserResetPasswordCommands(): void
    {
        $pdfPath  = WRITEPATH . 'exports/test-cli-report.pdf';
        $xlsxPath = WRITEPATH . 'exports/test-cli-report.xlsx';
        @unlink($pdfPath);
        @unlink($xlsxPath);

        $this->assertSame(EXIT_SUCCESS, $this->runCmd(ReportExportCommand::class, [], [
            '--type=stock',
            '--format=pdf',
            '--out=' . $pdfPath,
        ]));
        $this->assertFileExists($pdfPath);
        $this->assertStringStartsWith('%PDF-', (string) file_get_contents($pdfPath));

        $this->assertSame(EXIT_SUCCESS, $this->runCmd(ReportExportCommand::class, [], [
            '--type=stock_in',
            '--format=xlsx',
            '--out=' . $xlsxPath,
        ]));
        $this->assertFileExists($xlsxPath);
        $this->assertStringStartsWith('PK', (string) file_get_contents($xlsxPath));

        @unlink($pdfPath);
        @unlink($xlsxPath);

        // User password reset
        $this->assertSame(EXIT_SUCCESS, $this->runCmd(UserResetPasswordCommand::class, ['admin'], ['--password=NewPass123']));
        $db   = \Config\Database::connect('tests');
        $user = $db->table('users')->where('username', 'admin')->get()->getRowArray();
        $this->assertTrue(password_verify('NewPass123', $user['password_hash']));

        // Reject too short password or missing user
        $this->assertSame(EXIT_ERROR, $this->runCmd(UserResetPasswordCommand::class, ['admin'], ['--password=123']));
        $this->assertSame(EXIT_ERROR, $this->runCmd(UserResetPasswordCommand::class, ['tidak_ada'], ['--password=NewPass123']));
    }
}

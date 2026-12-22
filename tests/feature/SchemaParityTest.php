<?php

use App\Models\StockInModel;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/**
 * @internal
 */
final class SchemaParityTest extends CIUnitTestCase
{
    public function testLocalSchemaHasRequiredColumnsAndTables(): void
    {
        $db = Database::connect();

        $this->assertTrue(
            $db->fieldExists('purchase_price', 'stock_in_items'),
            'Column stock_in_items.purchase_price is missing.'
        );

        $this->assertTrue(
            $db->tableExists('stock_adjustments'),
            'Table stock_adjustments is missing. Run php spark migrate.'
        );

        if ($db->DBDriver === 'MySQLi') {
            $col = $db->query("SHOW COLUMNS FROM `{$db->prefixTable('stock_movements')}` LIKE 'movement_type'")->getRowArray();
            $this->assertIsArray($col);
            $this->assertStringContainsString('adjustment_in', (string) ($col['Type'] ?? ''));
            $this->assertStringContainsString('adjustment_out', (string) ($col['Type'] ?? ''));
        }
    }

    public function testStockInFilteredListQueryRunsCleanly(): void
    {
        $model = new StockInModel();
        $rows  = $model->getFilteredList();

        $this->assertIsArray($rows);
    }
}

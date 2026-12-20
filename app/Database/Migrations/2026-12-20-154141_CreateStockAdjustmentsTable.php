<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStockAdjustmentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'adjustment_number' => ['type' => 'VARCHAR', 'constraint' => 30],
            'product_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'adjustment_date'   => ['type' => 'DATE'],
            'system_stock'      => ['type' => 'INT', 'constraint' => 11],
            'actual_stock'      => ['type' => 'INT', 'constraint' => 11],
            'difference'        => ['type' => 'INT', 'constraint' => 11],
            'reason'            => ['type' => 'TEXT'],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('adjustment_number');
        $this->forge->addKey('product_id');
        $this->forge->addKey('adjustment_date');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('stock_adjustments');

        if ($this->db->DBDriver === 'MySQLi') {
            $table = $this->db->prefixTable('stock_movements');
            $this->db->query(
                "ALTER TABLE `{$table}` MODIFY COLUMN `movement_type` ENUM('in','out','reversal_in','reversal_out','opening','adjustment_in','adjustment_out') NOT NULL"
            );
        }
    }

    public function down()
    {
        if ($this->db->DBDriver === 'MySQLi') {
            $table = $this->db->prefixTable('stock_movements');
            $this->db->query(
                "ALTER TABLE `{$table}` MODIFY COLUMN `movement_type` ENUM('in','out','reversal_in','reversal_out','opening') NOT NULL"
            );
        }

        $this->forge->dropTable('stock_adjustments', true);
    }
}

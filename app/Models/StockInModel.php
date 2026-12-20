<?php

namespace App\Models;

use App\Libraries\InventoryConstants;
use CodeIgniter\Model;

class StockInModel extends Model
{
    public const STATUS_POSTED   = InventoryConstants::TX_STATUS_POSTED;
    public const STATUS_REVERSED = InventoryConstants::TX_STATUS_REVERSED;

    protected $table            = 'stock_ins';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'transaction_number',
        'type',
        'supplier_id',
        'transaction_date',
        'notes',
        'user_id',
        'status',
        'reversal_of_id',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function generateTransactionNumber(?string $date = null): string
    {
        $ymd    = $date ? date('Ymd', strtotime($date)) : date('Ymd');
        $prefix = 'MSK-' . $ymd . '-';

        $last = $this->select('transaction_number')
            ->like('transaction_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $nextSeq = 1;
        if (is_array($last) && ! empty($last['transaction_number'])) {
            $parts   = explode('-', $last['transaction_number']);
            $lastSeq = (int) end($parts);
            $nextSeq = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredList(
        ?string $search = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?int $supplierId = null,
        ?string $status = null,
        int $perPage = 10
    ): array {
        $itemsTable = $this->db->prefixTable('stock_in_items');
        $insTable   = $this->db->prefixTable('stock_ins');

        $builder = $this->select(
            "stock_ins.*, suppliers.name as supplier_name, users.name as user_name, " .
            "COALESCE((SELECT COUNT(*) FROM {$itemsTable} si WHERE si.stock_in_id = {$insTable}.id), 0) as item_count, " .
            "COALESCE((SELECT SUM(si.quantity) FROM {$itemsTable} si WHERE si.stock_in_id = {$insTable}.id), 0) as total_qty, " .
            "COALESCE((SELECT SUM(si.quantity * si.purchase_price) FROM {$itemsTable} si WHERE si.stock_in_id = {$insTable}.id), 0) as total_value"
        )
            ->join('suppliers', 'suppliers.id = stock_ins.supplier_id', 'left')
            ->join('users', 'users.id = stock_ins.user_id', 'left');

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $builder->groupStart()
                ->like('stock_ins.transaction_number', $term)
                ->orLike('suppliers.name', $term)
                ->orLike('stock_ins.notes', $term)
                ->groupEnd();
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $builder->where('stock_ins.transaction_date >=', $dateFrom);
        }

        if ($dateTo !== null && $dateTo !== '') {
            $builder->where('stock_ins.transaction_date <=', $dateTo);
        }

        if ($supplierId !== null && $supplierId > 0) {
            $builder->where('stock_ins.supplier_id', $supplierId);
        }

        if ($status === self::STATUS_POSTED || $status === self::STATUS_REVERSED) {
            $builder->where('stock_ins.status', $status);
        }

        return $builder->orderBy('stock_ins.id', 'DESC')->paginate($perPage, 'default');
    }

    public function findDetail(int $id): ?array
    {
        $row = $this->select('stock_ins.*, suppliers.name as supplier_name, suppliers.code as supplier_code, suppliers.contact_name as supplier_contact, suppliers.phone as supplier_phone, users.name as user_name, users.username as user_username')
            ->join('suppliers', 'suppliers.id = stock_ins.supplier_id', 'left')
            ->join('users', 'users.id = stock_ins.user_id', 'left')
            ->where('stock_ins.id', $id)
            ->first();

        return is_array($row) ? $row : null;
    }
}

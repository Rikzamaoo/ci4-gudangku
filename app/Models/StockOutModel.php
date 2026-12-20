<?php

namespace App\Models;

use App\Libraries\InventoryConstants;
use CodeIgniter\Model;

class StockOutModel extends Model
{
    public const STATUS_POSTED   = InventoryConstants::TX_STATUS_POSTED;
    public const STATUS_REVERSED = InventoryConstants::TX_STATUS_REVERSED;

    protected $table            = 'stock_outs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'transaction_number',
        'destination',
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
        $prefix = 'KLR-' . $ymd . '-';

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
        ?string $destination = null,
        ?string $status = null,
        int $perPage = 10
    ): array {
        $itemsTable = $this->db->prefixTable('stock_out_items');
        $outsTable  = $this->db->prefixTable('stock_outs');

        $builder = $this->select(
            "stock_outs.*, users.name as user_name, " .
            "COALESCE((SELECT COUNT(*) FROM {$itemsTable} so WHERE so.stock_out_id = {$outsTable}.id), 0) as item_count, " .
            "COALESCE((SELECT SUM(so.quantity) FROM {$itemsTable} so WHERE so.stock_out_id = {$outsTable}.id), 0) as total_qty"
        )
            ->join('users', 'users.id = stock_outs.user_id', 'left');

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $builder->groupStart()
                ->like('stock_outs.transaction_number', $term)
                ->orLike('stock_outs.destination', $term)
                ->orLike('stock_outs.notes', $term)
                ->groupEnd();
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $builder->where('stock_outs.transaction_date >=', $dateFrom);
        }

        if ($dateTo !== null && $dateTo !== '') {
            $builder->where('stock_outs.transaction_date <=', $dateTo);
        }

        if ($destination !== null && trim($destination) !== '') {
            $builder->like('stock_outs.destination', trim($destination));
        }

        if ($status === self::STATUS_POSTED || $status === self::STATUS_REVERSED) {
            $builder->where('stock_outs.status', $status);
        }

        return $builder->orderBy('stock_outs.id', 'DESC')->paginate($perPage, 'default');
    }

    public function findDetail(int $id): ?array
    {
        $row = $this->select('stock_outs.*, users.name as user_name, users.username as user_username')
            ->join('users', 'users.id = stock_outs.user_id', 'left')
            ->where('stock_outs.id', $id)
            ->first();

        return is_array($row) ? $row : null;
    }
}

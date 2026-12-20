<?php

if (! function_exists('gk_low_stock_alerts')) {
    /**
     * Ambil daftar ringkas barang dengan stok menipis atau habis untuk notifikasi topbar.
     * Aman dipanggil dari layout di halaman manapun (termasuk saat DB belum siap di unit test).
     *
     * @return list<array<string, mixed>>
     */
    function gk_low_stock_alerts(int $limit = 5): array
    {
        try {
            $db = \Config\Database::connect();
            if (! $db->tableExists('products')) {
                return [];
            }

            return $db->table('products p')
                ->select('p.id, p.code, p.name, p.stock, p.stock_minimum, u.code as unit_code')
                ->join('units u', 'u.id = p.unit_id', 'left')
                ->where('p.deleted_at', null)
                ->where('p.is_active', 1)
                ->where('p.stock <= p.stock_minimum', null, false)
                ->orderBy('p.stock', 'ASC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (! function_exists('gk_format_rupiah')) {
    function gk_format_rupiah(float|int|string|null $amount): string
    {
        $val = (float) ($amount ?? 0);

        return 'Rp ' . number_format($val, 0, ',', '.');
    }
}

if (! function_exists('gk_pagination_info')) {
    /**
     * Hitung rentang data yang sedang ditampilkan oleh CodeIgniter Pager.
     *
     * @return array{from: int, to: int, total: int}
     */
    function gk_pagination_info($pager, int $currentCount, string $group = 'default'): array
    {
        if (! $pager) {
            return ['from' => $currentCount > 0 ? 1 : 0, 'to' => $currentCount, 'total' => $currentCount];
        }

        $total       = (int) $pager->getTotal($group);
        $currentPage = max(1, (int) $pager->getCurrentPage($group));
        $perPage     = max(1, (int) $pager->getPerPage($group));

        if ($total === 0 || $currentCount === 0) {
            return ['from' => 0, 'to' => 0, 'total' => 0];
        }

        $from = (($currentPage - 1) * $perPage) + 1;
        $to   = min($total, $from + $currentCount - 1);

        return [
            'from'  => $from,
            'to'    => $to,
            'total' => $total,
        ];
    }
}

if (! function_exists('gk_field_error')) {
    /**
     * Ambil pesan error validasi spesifik per field dari flashdata 'errors'.
     */
    function gk_field_error(string $field): string
    {
        $errors = session()->getFlashdata('errors');
        if (! is_array($errors) || ! isset($errors[$field])) {
            return '';
        }

        return (string) $errors[$field];
    }
}

if (! function_exists('gk_invalid_class')) {
    /**
     * Kembalikan class 'is-invalid' jika field memiliki error validasi.
     */
    function gk_invalid_class(string $field): string
    {
        return gk_field_error($field) !== '' ? 'is-invalid' : '';
    }
}


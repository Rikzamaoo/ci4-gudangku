<?php

namespace App\Libraries;

final class InventoryConstants
{
    public const ROLE_ADMIN   = 'admin';
    public const ROLE_PETUGAS = 'petugas';

    public const STATUS_ACTIVE   = 1;
    public const STATUS_INACTIVE = 0;

    public const STOCK_NORMAL = 'normal';
    public const STOCK_LOW    = 'low';
    public const STOCK_OUT    = 'out';

    public const TX_STATUS_POSTED   = 'posted';
    public const TX_STATUS_REVERSED = 'reversed';

    public const STOCK_IN_TYPE_RECEIPT  = 'receipt';
    public const STOCK_IN_TYPE_OPENING  = 'opening_balance';
    public const STOCK_IN_TYPE_REVERSAL = 'reversal';

    public const MOVEMENT_IN             = 'in';
    public const MOVEMENT_OUT            = 'out';
    public const MOVEMENT_REVERSAL_IN    = 'reversal_in';
    public const MOVEMENT_REVERSAL_OUT   = 'reversal_out';
    public const MOVEMENT_OPENING        = 'opening';
    public const MOVEMENT_ADJUSTMENT_IN  = 'adjustment_in';
    public const MOVEMENT_ADJUSTMENT_OUT = 'adjustment_out';

    public const REPORT_PRODUCTS  = 'products';
    public const REPORT_STOCK     = 'stock';
    public const REPORT_STOCK_IN  = 'stock_in';
    public const REPORT_STOCK_OUT = 'stock_out';
    public const REPORT_MOVEMENTS = 'movements';

    /**
     * Label human-readable untuk setiap tipe pergerakan stok.
     *
     * @return array<string, string>
     */
    public static function movementLabels(): array
    {
        return [
            self::MOVEMENT_IN             => 'Barang Masuk',
            self::MOVEMENT_OUT            => 'Barang Keluar',
            self::MOVEMENT_REVERSAL_IN    => 'Reversal Masuk',
            self::MOVEMENT_REVERSAL_OUT   => 'Reversal Keluar',
            self::MOVEMENT_OPENING        => 'Saldo Awal',
            self::MOVEMENT_ADJUSTMENT_IN  => 'Penyesuaian (+)',
            self::MOVEMENT_ADJUSTMENT_OUT => 'Penyesuaian (-)',
        ];
    }

    /**
     * Daftar jenis laporan yang tersedia.
     *
     * @return array<string, string>
     */
    public static function reportLabels(): array
    {
        return [
            self::REPORT_PRODUCTS  => 'Laporan Data Barang',
            self::REPORT_STOCK     => 'Laporan Stok Terkini',
            self::REPORT_STOCK_IN  => 'Laporan Barang Masuk',
            self::REPORT_STOCK_OUT => 'Laporan Barang Keluar',
            self::REPORT_MOVEMENTS => 'Laporan Pergerakan Stok',
        ];
    }
}

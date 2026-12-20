<?php

namespace App\Database\Seeds;

use App\Services\StockService;
use CodeIgniter\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Kategori
        $categories = [
            ['code' => 'KAT-ELK', 'name' => 'Elektronik & Perangkat', 'description' => 'Perangkat scanner, printer resi, timbangan digital, dan kabel'],
            ['code' => 'KAT-ATK', 'name' => 'Alat Tulis Kantor', 'description' => 'Kertas thermal, lakban tulis, spidol, dan perlengkapan administrasi'],
            ['code' => 'KAT-KMS', 'name' => 'Kemasan & Packing', 'description' => 'Kardus packing, bubble wrap, lakban bening, dan plastik polymailer'],
            ['code' => 'KAT-KBR', 'name' => 'Kebersihan & Operasional', 'description' => 'Peralatan kebersihan gudang dan perlengkapan harian'],
            ['code' => 'KAT-K3',  'name' => 'Keselamatan Kerja (K3)', 'description' => 'Sarung tangan kerja, helm proyek, rompi, dan sepatu safety'],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $existing = $this->db->table('categories')->where('code', $cat['code'])->get()->getRowArray();
            if ($existing) {
                $categoryIds[$cat['code']] = (int) $existing['id'];
            } else {
                $this->db->table('categories')->insert([
                    'code'        => $cat['code'],
                    'name'        => $cat['name'],
                    'description' => $cat['description'],
                    'is_active'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $categoryIds[$cat['code']] = (int) $this->db->insertID();
            }
        }

        // 2. Satuan
        $units = [
            ['code' => 'PCS',  'name' => 'Pieces'],
            ['code' => 'BOX',  'name' => 'Box / Dus'],
            ['code' => 'ROLL', 'name' => 'Roll'],
            ['code' => 'PACK', 'name' => 'Pack'],
            ['code' => 'SET',  'name' => 'Set'],
        ];

        $unitIds = [];
        foreach ($units as $unit) {
            $existing = $this->db->table('units')->where('code', $unit['code'])->get()->getRowArray();
            if ($existing) {
                $unitIds[$unit['code']] = (int) $existing['id'];
            } else {
                $this->db->table('units')->insert([
                    'code'       => $unit['code'],
                    'name'       => $unit['name'],
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $unitIds[$unit['code']] = (int) $this->db->insertID();
            }
        }

        // 3. Supplier
        $suppliers = [
            [
                'code'         => 'SUP-MJM',
                'name'         => 'PT Mitra Jaya Mandiri',
                'contact_name' => 'Hendra Wijaya',
                'phone'        => '0812-8890-1122',
                'email'        => 'sales@mitrajayamandiri.co.id',
                'address'      => 'Jl. Industri Jababeka Blok C-14, Bekasi',
                'notes'        => 'Pemasok perangkat elektronik dan printer barcode',
            ],
            [
                'code'         => 'SUP-BGP',
                'name'         => 'CV Berkah Grafika Packing',
                'contact_name' => 'Rina Kusuma',
                'phone'        => '0813-4567-8910',
                'email'        => 'order@berkahpacking.id',
                'address'      => 'Jl. Raya Kaligawe KM 6, Semarang',
                'notes'        => 'Pemasok kardus, bubble wrap, lakban, dan kertas label',
            ],
            [
                'code'         => 'SUP-SJA',
                'name'         => 'PT Sentosa Jaya Abadi',
                'contact_name' => 'Dedi Kurniawan',
                'phone'        => '0821-3344-5566',
                'email'        => 'distribusi@sentosajaya.id',
                'address'      => 'Kawasan Pergudangan Margomulyo No. 28, Surabaya',
                'notes'        => 'Pemasok perlengkapan ATK dan operasional gudang',
            ],
            [
                'code'         => 'SUP-K3N',
                'name'         => 'CV Karya Nusantara Safety',
                'contact_name' => 'Agus Setiawan',
                'phone'        => '0857-7788-9900',
                'email'        => 'cs@karyasafety.co.id',
                'address'      => 'Jl. Soekarno Hatta No. 115, Bandung',
                'notes'        => 'Pemasok APD dan keselamatan kerja gudang',
            ],
        ];

        $supplierIds = [];
        foreach ($suppliers as $sup) {
            $existing = $this->db->table('suppliers')->where('code', $sup['code'])->get()->getRowArray();
            if ($existing) {
                $supplierIds[$sup['code']] = (int) $existing['id'];
            } else {
                $this->db->table('suppliers')->insert([
                    'code'         => $sup['code'],
                    'name'         => $sup['name'],
                    'contact_name' => $sup['contact_name'],
                    'phone'        => $sup['phone'],
                    'email'        => $sup['email'],
                    'address'      => $sup['address'],
                    'notes'        => $sup['notes'],
                    'is_active'    => 1,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
                $supplierIds[$sup['code']] = (int) $this->db->insertID();
            }
        }

        // 4. Produk (stok awal 0; akan diisi melalui transaksi barang masuk di bawah jika transaksi belum ada)
        $products = [
            [
                'code'           => 'BRG-001',
                'name'           => 'Scanner Barcode Wireless 2D',
                'category'       => 'KAT-ELK',
                'unit'           => 'PCS',
                'purchase_price' => 485000,
                'stock_minimum'  => 5,
                'description'    => 'Scanner barcode 2D USB & Bluetooth untuk meja packing',
            ],
            [
                'code'           => 'BRG-002',
                'name'           => 'Printer Label Resi Thermal 80mm',
                'category'       => 'KAT-ELK',
                'unit'           => 'PCS',
                'purchase_price' => 1150000,
                'stock_minimum'  => 3,
                'description'    => 'Printer thermal direct untuk cetak resi pengiriman',
            ],
            [
                'code'           => 'BRG-003',
                'name'           => 'Kertas Thermal 80x40mm (Isi 10 Roll)',
                'category'       => 'KAT-ATK',
                'unit'           => 'BOX',
                'purchase_price' => 135000,
                'stock_minimum'  => 10,
                'description'    => 'Stiker label resi thermal 80x40mm tahan air',
            ],
            [
                'code'           => 'BRG-004',
                'name'           => 'Kardus Packing 30x20x15cm',
                'category'       => 'KAT-KMS',
                'unit'           => 'PACK',
                'purchase_price' => 68000,
                'stock_minimum'  => 15,
                'description'    => 'Isi 20 pcs kardus gelombang single wall per pack',
            ],
            [
                'code'           => 'BRG-005',
                'name'           => 'Lakban Bening 48mm x 90 Yard',
                'category'       => 'KAT-KMS',
                'unit'           => 'ROLL',
                'purchase_price' => 14500,
                'stock_minimum'  => 20,
                'description'    => 'Lakban perekat kuat untuk segel dus pengiriman',
            ],
            [
                'code'           => 'BRG-006',
                'name'           => 'Bubble Wrap 125cm x 50m',
                'category'       => 'KAT-KMS',
                'unit'           => 'ROLL',
                'purchase_price' => 165000,
                'stock_minimum'  => 4,
                'description'    => 'Pelindung barang pecah belah ukuran standar',
            ],
            [
                'code'           => 'BRG-007',
                'name'           => 'Spidol Permanen Hitam (Isi 12)',
                'category'       => 'KAT-ATK',
                'unit'           => 'BOX',
                'purchase_price' => 84000,
                'stock_minimum'  => 5,
                'description'    => 'Spidol penanda kode rak dan kardus',
            ],
            [
                'code'           => 'BRG-008',
                'name'           => 'Sarung Tangan Kerja Anti-Slip',
                'category'       => 'KAT-K3',
                'unit'           => 'SET',
                'purchase_price' => 28000,
                'stock_minimum'  => 10,
                'description'    => 'Sarung tangan pelindung untuk bongkar muat gudang',
            ],
        ];

        $productIds = [];
        foreach ($products as $prod) {
            $existing = $this->db->table('products')->where('code', $prod['code'])->get()->getRowArray();
            if ($existing) {
                $productIds[$prod['code']] = (int) $existing['id'];
            } else {
                $this->db->table('products')->insert([
                    'code'           => $prod['code'],
                    'name'           => $prod['name'],
                    'category_id'    => $categoryIds[$prod['category']],
                    'unit_id'        => $unitIds[$prod['unit']],
                    'purchase_price' => $prod['purchase_price'],
                    'stock'          => 0,
                    'stock_minimum'  => $prod['stock_minimum'],
                    'description'    => $prod['description'],
                    'is_active'      => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
                $productIds[$prod['code']] = (int) $this->db->insertID();
            }
        }

        // 5. Contoh transaksi awal jika belum ada transaksi sama sekali, agar stok & histori langsung terisi konsisten
        $hasTx = ((int) $this->db->table('stock_ins')->countAllResults() > 0)
            || ((int) $this->db->table('stock_outs')->countAllResults() > 0);

        if (! $hasTx) {
            $adminUser = $this->db->table('users u')
                ->select('u.id')
                ->join('roles r', 'r.id = u.role_id', 'inner')
                ->where('r.name', 'admin')
                ->get()
                ->getRowArray();
            $petugasUser = $this->db->table('users u')
                ->select('u.id')
                ->join('roles r', 'r.id = u.role_id', 'inner')
                ->where('r.name', 'petugas')
                ->get()
                ->getRowArray();

            $adminId   = (int) ($adminUser['id'] ?? 1);
            $petugasId = (int) ($petugasUser['id'] ?? $adminId);

            $stockService = new StockService($this->db);

            // Barang Masuk #1: Perangkat Elektronik
            $stockService->createStockIn(
                [
                    'supplier_id'      => $supplierIds['SUP-MJM'],
                    'transaction_date' => date('Y-m-d', strtotime('-5 days')),
                    'notes'            => 'Pengadaan awal perangkat scan & cetak resi gudang',
                ],
                [
                    ['product_id' => $productIds['BRG-001'], 'quantity' => 15, 'purchase_price' => 485000],
                    ['product_id' => $productIds['BRG-002'], 'quantity' => 6,  'purchase_price' => 1150000],
                ],
                $adminId
            );

            // Barang Masuk #2: Material Kemasan & K3
            $stockService->createStockIn(
                [
                    'supplier_id'      => $supplierIds['SUP-BGP'],
                    'transaction_date' => date('Y-m-d', strtotime('-3 days')),
                    'notes'            => 'Restock perlengkapan packing dan label resi',
                ],
                [
                    ['product_id' => $productIds['BRG-003'], 'quantity' => 12, 'purchase_price' => 135000],
                    ['product_id' => $productIds['BRG-004'], 'quantity' => 35, 'purchase_price' => 68000],
                    ['product_id' => $productIds['BRG-005'], 'quantity' => 50, 'purchase_price' => 14500],
                    ['product_id' => $productIds['BRG-006'], 'quantity' => 8,  'purchase_price' => 165000],
                ],
                $petugasId
            );

            // Barang Masuk #3: ATK & Safety (meninggalkan BRG-008 sengaja di stok 0 sebagai contoh Out of Stock)
            $stockService->createStockIn(
                [
                    'supplier_id'      => $supplierIds['SUP-SJA'],
                    'transaction_date' => date('Y-m-d', strtotime('-1 days')),
                    'notes'            => 'Pengisian alat tulis penanda rak',
                ],
                [
                    ['product_id' => $productIds['BRG-007'], 'quantity' => 14, 'purchase_price' => 84000],
                ],
                $petugasId
            );

            // Barang Keluar #1: Distribusi operasional (membuat BRG-003 & BRG-006 masuk kategori Low Stock sebagai contoh alert)
            $stockService->createStockOut(
                [
                    'destination'      => 'Tim Packing Area A',
                    'transaction_date' => date('Y-m-d'),
                    'notes'            => 'Kebutuhan operasional pengiriman harian',
                ],
                [
                    ['product_id' => $productIds['BRG-001'], 'quantity' => 3],
                    ['product_id' => $productIds['BRG-003'], 'quantity' => 5],  // sisa 7 (<= min 10 -> Low Stock)
                    ['product_id' => $productIds['BRG-004'], 'quantity' => 10], // sisa 25 (> min 15 -> Normal)
                    ['product_id' => $productIds['BRG-005'], 'quantity' => 12], // sisa 38 (> min 20 -> Normal)
                    ['product_id' => $productIds['BRG-006'], 'quantity' => 5],  // sisa 3 (<= min 4 -> Low Stock)
                ],
                $petugasId
            );
        }
    }
}

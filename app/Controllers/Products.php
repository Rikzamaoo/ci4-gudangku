<?php
namespace App\Controllers;
use App\Libraries\InventoryConstants;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\StockMovementModel;
use App\Models\UnitModel;

class Products extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $unitModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->unitModel = new UnitModel();
    }

    public function index()
    {
        $keyword      = $this->request->getGet('search');
        $category_id  = $this->request->getGet('category');
        $stock_status = $this->request->getGet('stock_status');

        $data = [
            'title'               => 'Data Produk',
            'subtitle'            => 'Kelola daftar barang, kode SKU, kategori, harga beli, dan batas stok minimum',
            'breadcrumbs'         => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Produk'],
            ],
            'products'            => $this->productModel->getProductsWithRelations($keyword, $category_id, $stock_status),
            'pager'               => $this->productModel->pager,
            'categories'          => $this->categoryModel->where('is_active', 1)->findAll(),
            'search'              => $keyword,
            'category_filter'     => $category_id,
            'stock_status_filter' => $stock_status,
        ];
        return view('products/index', $data);
    }

    public function new()
    {
        return view('products/form', [
            'title'       => 'Tambah Produk',
            'subtitle'    => 'Daftarkan barang baru beserta kategori, satuan, dan batas stok minimum',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Produk', 'url' => site_url('/products')],
                ['label' => 'Tambah Produk'],
            ],
            'product'     => null,
            'categories'  => $this->categoryModel->where('is_active', 1)->findAll(),
            'units'       => $this->unitModel->where('is_active', 1)->findAll(),
        ]);
    }

    public function create()
    {
        $rules = [
            'code'           => 'required|is_unique[products.code]',
            'name'           => 'required',
            'category_id'    => 'required|numeric',
            'unit_id'        => 'required|numeric',
            'purchase_price' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'stock_minimum'  => 'permit_empty|integer|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->productModel->save([
            'code'           => $this->request->getPost('code'),
            'name'           => $this->request->getPost('name'),
            'category_id'    => $this->request->getPost('category_id'),
            'unit_id'        => $this->request->getPost('unit_id'),
            'purchase_price' => $this->request->getPost('purchase_price') ?: 0,
            'stock_minimum'  => $this->request->getPost('stock_minimum') ?: 0,
            'description'    => $this->request->getPost('description'),
            'stock'          => 0, // Stok awal 0, akan bertambah lewat transaksi
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Data produk tidak ditemukan.');
        }

        $data = [
            'title'       => 'Edit Produk',
            'subtitle'    => 'Perbarui informasi barang, harga beli, atau batas stok minimum',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Produk', 'url' => site_url('/products')],
                ['label' => 'Edit Produk'],
            ],
            'product'     => $product,
            'categories'  => $this->categoryModel->where('is_active', 1)->findAll(),
            'units'       => $this->unitModel->where('is_active', 1)->findAll(),
        ];

        return view('products/form', $data);
    }

    public function update($id)
    {
        $rules = [
            'code'           => "required|is_unique[products.code,id,{$id}]",
            'name'           => 'required',
            'category_id'    => 'required|numeric',
            'unit_id'        => 'required|numeric',
            'purchase_price' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'stock_minimum'  => 'permit_empty|integer|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Jangan update stok dari sini (stok hanya berubah via transaksi)
        $this->productModel->update($id, [
            'code'           => $this->request->getPost('code'),
            'name'           => $this->request->getPost('name'),
            'category_id'    => $this->request->getPost('category_id'),
            'unit_id'        => $this->request->getPost('unit_id'),
            'purchase_price' => $this->request->getPost('purchase_price') ?: 0,
            'stock_minimum'  => $this->request->getPost('stock_minimum') ?: 0,
            'description'    => $this->request->getPost('description'),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function show(int $id)
    {
        $product = $this->productModel->findWithRelations($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Data produk tidak ditemukan.');
        }

        $movementModel = new StockMovementModel();

        return view('products/show', [
            'title'           => 'Detail Produk',
            'subtitle'        => 'Informasi lengkap stok, harga, dan histori pergerakan barang',
            'breadcrumbs'     => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Produk', 'url' => site_url('/products')],
                ['label' => $product['name']],
            ],
            'product'         => $product,
            'movements'       => $movementModel->getRecentByProduct($id, 10),
            'movement_labels' => InventoryConstants::movementLabels(),
        ]);
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Data produk tidak ditemukan.');
        }

        if ($this->productModel->hasTransactionHistory((int) $id)) {
            $this->productModel->update($id, ['is_active' => InventoryConstants::STATUS_INACTIVE]);

            return redirect()->to('/products')->with(
                'warning',
                "Produk \"{$product['name']}\" memiliki riwayat transaksi sehingga tidak dihapus permanen, melainkan dinonaktifkan (BR-08)."
            );
        }

        $this->productModel->delete($id);
        return redirect()->to('/products')->with('success', 'Produk berhasil dihapus.');
    }

    public function importForm()
    {
        return view('products/import', [
            'title'       => 'Import Produk (CSV)',
            'subtitle'    => 'Tambahkan banyak master barang sekaligus dari file CSV secara transaksional',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Barang', 'url' => site_url('/products')],
                ['label' => 'Import CSV'],
            ],
        ]);
    }

    public function importTemplate()
    {
        $fp = fopen('php://temp', 'w+');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, ['code', 'name', 'category_code', 'unit_code', 'purchase_price', 'stock_minimum', 'description', 'is_active']);
        fputcsv($fp, ['SKU-CONTOH-01', 'Kardus Polos Besar', 'KEMASAN', 'PCS', '5000', '20', 'Kardus 40x40cm', '1']);
        fputcsv($fp, ['SKU-CONTOH-02', 'Lakban Bening 48mm', 'KEMASAN', 'ROL', '12000', '10', 'Lakban bening 90 yard', '1']);
        rewind($fp);
        $csv = (string) stream_get_contents($fp);
        fclose($fp);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template-import-produk.csv"')
            ->setBody($csv);
    }

    public function import()
    {
        $file = $this->request->getFile('csv_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/products/import')->with('error', 'File CSV wajib diunggah dan tidak boleh rusak.');
        }

        if ($file->getSizeByUnit('kb') > 2048) {
            return redirect()->to('/products/import')->with('error', 'Ukuran file CSV maksimal 2 MB.');
        }

        if (strtolower((string) $file->getClientExtension()) !== 'csv') {
            return redirect()->to('/products/import')->with('error', 'Format file harus .csv.');
        }

        $handle = fopen($file->getTempName(), 'r');
        if ($handle === false) {
            return redirect()->to('/products/import')->with('error', 'File CSV tidak dapat dibaca.');
        }

        $header = fgetcsv($handle);
        if (! is_array($header) || empty($header)) {
            fclose($handle);

            return redirect()->to('/products/import')->with('error', 'File CSV kosong atau tidak memiliki baris header.');
        }

        // Hapus UTF-8 BOM pada kolom pertama jika ada
        $header[0] = (string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $headerMap = [];
        foreach ($header as $idx => $col) {
            $headerMap[strtolower(trim((string) $col))] = $idx;
        }

        $requiredCols = ['code', 'name', 'category_code', 'unit_code'];
        foreach ($requiredCols as $req) {
            if (! array_key_exists($req, $headerMap)) {
                fclose($handle);

                return redirect()->to('/products/import')->with(
                    'error',
                    "Header CSV tidak lengkap. Kolom wajib: " . implode(', ', $requiredCols) . '.'
                );
            }
        }

        $categoryMap = [];
        foreach ($this->categoryModel->where('is_active', InventoryConstants::STATUS_ACTIVE)->findAll() as $cat) {
            $categoryMap[strtoupper(trim((string) $cat['code']))] = (int) $cat['id'];
        }

        $unitMap = [];
        foreach ($this->unitModel->where('is_active', InventoryConstants::STATUS_ACTIVE)->findAll() as $unit) {
            $unitMap[strtoupper(trim((string) $unit['code']))] = (int) $unit['id'];
        }

        $existingCodes = [];
        foreach ($this->productModel->select('code')->withDeleted()->findAll() as $p) {
            $existingCodes[strtoupper(trim((string) $p['code']))] = true;
        }

        $seenInCsv    = [];
        $rowsToSave   = [];
        $errors       = [];
        $dataRowCount = 0;
        $lineNum      = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $lineNum++;
            // Lewati baris kosong penuh
            if (count(array_filter($row, static fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $dataRowCount++;
            if ($dataRowCount > 500) {
                fclose($handle);

                return redirect()->to('/products/import')->with('error', 'Jumlah baris data maksimal 500 baris per import.');
            }

            $get = static function (string $key) use ($row, $headerMap): string {
                return isset($headerMap[$key]) ? trim((string) ($row[$headerMap[$key]] ?? '')) : '';
            };

            $code     = $get('code');
            $name     = $get('name');
            $catCode  = strtoupper($get('category_code'));
            $unitCode = strtoupper($get('unit_code'));
            $priceRaw = $get('purchase_price');
            $minRaw   = $get('stock_minimum');
            $desc     = $get('description');
            $actRaw   = $get('is_active');

            $codeKey = strtoupper($code);
            if ($code === '' || mb_strlen($code) > 50) {
                $errors[] = "Baris {$lineNum}: kode SKU wajib diisi (maks. 50 karakter).";
            } elseif (isset($seenInCsv[$codeKey])) {
                $errors[] = "Baris {$lineNum}: kode SKU '{$code}' duplikat di dalam file CSV.";
            } elseif (isset($existingCodes[$codeKey])) {
                $errors[] = "Baris {$lineNum}: kode SKU '{$code}' sudah terdaftar di database.";
            } else {
                $seenInCsv[$codeKey] = true;
            }

            if (mb_strlen($name) < 2 || mb_strlen($name) > 150) {
                $errors[] = "Baris {$lineNum}: nama barang wajib 2–150 karakter.";
            }

            if ($catCode === '' || ! isset($categoryMap[$catCode])) {
                $errors[] = "Baris {$lineNum}: kode kategori '{$catCode}' tidak ditemukan atau nonaktif.";
            }

            if ($unitCode === '' || ! isset($unitMap[$unitCode])) {
                $errors[] = "Baris {$lineNum}: kode satuan '{$unitCode}' tidak ditemukan atau nonaktif.";
            }

            $price = 0.0;
            if ($priceRaw !== '') {
                if (! is_numeric($priceRaw) || (float) $priceRaw < 0) {
                    $errors[] = "Baris {$lineNum}: harga beli harus angka >= 0.";
                } else {
                    $price = round((float) $priceRaw, 2);
                }
            }

            $stockMin = 0;
            if ($minRaw !== '') {
                if (! ctype_digit($minRaw)) {
                    $errors[] = "Baris {$lineNum}: stok minimum harus bilangan bulat >= 0.";
                } else {
                    $stockMin = (int) $minRaw;
                }
            }

            $isActive = InventoryConstants::STATUS_ACTIVE;
            if ($actRaw !== '') {
                if ($actRaw !== '0' && $actRaw !== '1') {
                    $errors[] = "Baris {$lineNum}: kolom is_active hanya menerima 0 atau 1.";
                } else {
                    $isActive = (int) $actRaw;
                }
            }

            if (empty($errors)) {
                $rowsToSave[] = [
                    'code'           => $code,
                    'name'           => $name,
                    'category_id'    => $categoryMap[$catCode],
                    'unit_id'        => $unitMap[$unitCode],
                    'purchase_price' => $price,
                    'stock_minimum'  => $stockMin,
                    'description'    => $desc !== '' ? $desc : null,
                    'stock'          => 0,
                    'is_active'      => $isActive,
                ];
            }
        }

        fclose($handle);

        if (! empty($errors)) {
            $shown = array_slice($errors, 0, 20);
            if (count($errors) > 20) {
                $shown[] = '...dan ' . (count($errors) - 20) . ' error lainnya.';
            }

            return redirect()->to('/products/import')->with('import_errors', $shown);
        }

        if (empty($rowsToSave)) {
            return redirect()->to('/products/import')->with('error', 'Tidak ada baris data barang yang dapat diimpor.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            foreach ($rowsToSave as $payload) {
                if (! $this->productModel->insert($payload)) {
                    throw new \RuntimeException('Gagal menyimpan barang ' . $payload['code'] . '.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi import barang gagal diselesaikan.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/products/import')->with('error', 'Import dibatalkan: ' . $e->getMessage());
        }

        return redirect()->to('/products')->with('success', 'Berhasil mengimpor ' . count($rowsToSave) . ' barang.');
    }
}
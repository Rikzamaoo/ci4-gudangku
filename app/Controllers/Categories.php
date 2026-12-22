<?php
namespace App\Controllers;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('search');
        $builder = $this->categoryModel;

        if ($keyword) {
            $builder->groupStart()
                    ->like('name', $keyword)
                    ->orLike('code', $keyword)
                    ->groupEnd();
        }

        $data = [
            'title'       => 'Data Kategori',
            'subtitle'    => 'Kelompokkan jenis barang untuk mempermudah pencarian dan laporan stok',
            'category'    => null,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Kategori'],
            ],
            'categories'  => $builder->orderBy('id', 'DESC')->paginate(10, 'default'),
            'pager'       => $this->categoryModel->pager,
            'search'      => $keyword,
        ];
        return view('categories/index', $data);
    }

    public function new()
    {
        return view('categories/form', [
            'title'       => 'Tambah Kategori',
            'subtitle'    => 'Tambahkan kategori baru untuk pengelompokan produk',
            'category'    => null,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Kategori', 'url' => site_url('/categories')],
                ['label' => 'Tambah Kategori'],
            ],
        ]);
    }

    public function create()
    {
        $rules = [
            'code' => 'required|is_unique[categories.code]',
            'name' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->save([
            'code'        => $this->request->getPost('code'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/categories')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title'       => 'Edit Kategori',
            'subtitle'    => 'Perbarui kode, nama, atau status aktif kategori',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Kategori', 'url' => site_url('/categories')],
                ['label' => 'Edit Kategori'],
            ],
            'category'    => $category,
        ];

        return view('categories/form', $data);
    }

    public function update($id)
    {
        $rules = [
            'code' => "required|is_unique[categories.code,id,{$id}]",
            'name' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->update($id, [
            'code'        => $this->request->getPost('code'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $db   = \Config\Database::connect();
        $used = (int) $db->table('products')
            ->where('category_id', (int) $id)
            ->where('deleted_at', null)
            ->countAllResults();

        if ($used > 0) {
            return redirect()->to('/categories')->with(
                'error',
                "Kategori tidak dapat dihapus karena masih digunakan oleh {$used} produk aktif."
            );
        }

        $this->categoryModel->delete($id);
        return redirect()->to('/categories')->with('success', 'Kategori berhasil dihapus.');
    }

    public function importForm()
    {
        return view('categories/import', [
            'title'       => 'Import Kategori (CSV)',
            'subtitle'    => 'Tambahkan banyak kategori barang sekaligus dari file CSV secara transaksional',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Kategori', 'url' => site_url('/categories')],
                ['label' => 'Import CSV'],
            ],
        ]);
    }

    public function importTemplate()
    {
        $fp = fopen('php://temp', 'w+');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, ['code', 'name', 'description', 'is_active']);
        fputcsv($fp, ['KEMASAN', 'Kemasan & Packing', 'Kardus, lakban, bubble wrap', '1']);
        fputcsv($fp, ['ATK', 'Alat Tulis Kantor', 'Kertas, pulpen, map', '1']);
        rewind($fp);
        $csv = (string) stream_get_contents($fp);
        fclose($fp);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template-import-kategori.csv"')
            ->setBody($csv);
    }

    public function import()
    {
        $parsed = $this->readValidatedCsvUpload(['code', 'name']);
        if ($parsed['error'] !== null) {
            return redirect()->to('/categories/import')->with('error', $parsed['error']);
        }

        $headerMap     = $parsed['headerMap'];
        $existingCodes = [];
        foreach ($this->categoryModel->select('code')->withDeleted()->findAll() as $c) {
            $existingCodes[strtoupper(trim((string) $c['code']))] = true;
        }

        $seenInCsv  = [];
        $rowsToSave = [];
        $errors     = [];

        foreach ($parsed['rows'] as $entry) {
            $lineNum = $entry['line'];
            $row     = $entry['data'];
            $get     = static fn (string $k): string => isset($headerMap[$k]) ? trim((string) ($row[$headerMap[$k]] ?? '')) : '';

            $code   = $get('code');
            $name   = $get('name');
            $desc   = $get('description');
            $actRaw = $get('is_active');

            $codeKey = strtoupper($code);
            if ($code === '' || mb_strlen($code) > 50) {
                $errors[] = "Baris {$lineNum}: kode kategori wajib diisi (maks. 50 karakter).";
            } elseif (isset($seenInCsv[$codeKey])) {
                $errors[] = "Baris {$lineNum}: kode kategori '{$code}' duplikat di dalam file CSV.";
            } elseif (isset($existingCodes[$codeKey])) {
                $errors[] = "Baris {$lineNum}: kode kategori '{$code}' sudah terdaftar di database.";
            } else {
                $seenInCsv[$codeKey] = true;
            }

            if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
                $errors[] = "Baris {$lineNum}: nama kategori wajib 2–100 karakter.";
            }

            $isActive = 1;
            if ($actRaw !== '') {
                if ($actRaw !== '0' && $actRaw !== '1') {
                    $errors[] = "Baris {$lineNum}: kolom is_active hanya menerima 0 atau 1.";
                } else {
                    $isActive = (int) $actRaw;
                }
            }

            if (empty($errors)) {
                $rowsToSave[] = [
                    'code'        => $code,
                    'name'        => $name,
                    'description' => $desc !== '' ? $desc : null,
                    'is_active'   => $isActive,
                ];
            }
        }

        if (! empty($errors)) {
            $shown = array_slice($errors, 0, 20);
            if (count($errors) > 20) {
                $shown[] = '...dan ' . (count($errors) - 20) . ' error lainnya.';
            }

            return redirect()->to('/categories/import')->with('import_errors', $shown);
        }

        if (empty($rowsToSave)) {
            return redirect()->to('/categories/import')->with('error', 'Tidak ada baris data kategori yang dapat diimpor.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            foreach ($rowsToSave as $payload) {
                if (! $this->categoryModel->insert($payload)) {
                    throw new \RuntimeException('Gagal menyimpan kategori ' . $payload['code'] . '.');
                }
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi import kategori gagal diselesaikan.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/categories/import')->with('error', 'Import dibatalkan: ' . $e->getMessage());
        }

        return redirect()->to('/categories')->with('success', 'Berhasil mengimpor ' . count($rowsToSave) . ' kategori.');
    }
}
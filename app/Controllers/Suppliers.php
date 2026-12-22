<?php
namespace App\Controllers;
use App\Models\SupplierModel;

class Suppliers extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('search');
        $builder = $this->supplierModel;

        if ($keyword) {
            $builder->groupStart()
                    ->like('name', $keyword)
                    ->orLike('code', $keyword)
                    ->orLike('contact_name', $keyword)
                    ->groupEnd();
        }

        $data = [
            'title'       => 'Data Supplier',
            'subtitle'    => 'Kelola data pemasok barang, kontak PIC, telepon, dan alamat pengiriman',
            'supplier'    => null,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Supplier'],
            ],
            'suppliers'   => $builder->orderBy('id', 'DESC')->paginate(10, 'default'),
            'pager'       => $this->supplierModel->pager,
            'search'      => $keyword,
        ];
        return view('suppliers/index', $data);
    }

    public function new()
    {
        return view('suppliers/form', [
            'title'       => 'Tambah Supplier',
            'subtitle'    => 'Daftarkan pemasok barang baru ke sistem gudang',
            'supplier'    => null,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Supplier', 'url' => site_url('/suppliers')],
                ['label' => 'Tambah Supplier'],
            ],
        ]);
    }

    public function create()
    {
        $rules = [
            'code' => 'required|is_unique[suppliers.code]',
            'name' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->supplierModel->save([
            'code'         => $this->request->getPost('code'),
            'name'         => $this->request->getPost('name'),
            'contact_name' => $this->request->getPost('contact_name'),
            'phone'        => $this->request->getPost('phone'),
            'email'        => $this->request->getPost('email'),
            'address'      => $this->request->getPost('address'),
            'notes'        => $this->request->getPost('notes'),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/suppliers')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/suppliers')->with('error', 'Data supplier tidak ditemukan.');
        }

        $data = [
            'title'       => 'Edit Supplier',
            'subtitle'    => 'Perbarui profil pemasok, kontak PIC, atau status aktif',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Supplier', 'url' => site_url('/suppliers')],
                ['label' => 'Edit Supplier'],
            ],
            'supplier'    => $supplier,
        ];

        if (!$data['supplier']) {
            return redirect()->to('/suppliers')->with('error', 'Data supplier tidak ditemukan.');
        }

        return view('suppliers/form', $data);
    }

    public function update($id)
    {
        $rules = [
            'code' => "required|is_unique[suppliers.code,id,{$id}]",
            'name' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->supplierModel->update($id, [
            'code'         => $this->request->getPost('code'),
            'name'         => $this->request->getPost('name'),
            'contact_name' => $this->request->getPost('contact_name'),
            'phone'        => $this->request->getPost('phone'),
            'email'        => $this->request->getPost('email'),
            'address'      => $this->request->getPost('address'),
            'notes'        => $this->request->getPost('notes'),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/suppliers')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function delete($id)
    {
        $db   = \Config\Database::connect();
        $used = $db->tableExists('stock_ins')
            ? (int) $db->table('stock_ins')->where('supplier_id', (int) $id)->countAllResults()
            : 0;

        if ($used > 0) {
            $this->supplierModel->update($id, ['is_active' => 0]);

            return redirect()->to('/suppliers')->with(
                'warning',
                'Supplier memiliki histori transaksi barang masuk sehingga dinonaktifkan agar histori transaksi tetap terjaga.'
            );
        }

        $this->supplierModel->delete($id);
        return redirect()->to('/suppliers')->with('success', 'Supplier berhasil dihapus.');
    }

    public function importForm()
    {
        return view('suppliers/import', [
            'title'       => 'Import Supplier (CSV)',
            'subtitle'    => 'Tambahkan banyak data supplier sekaligus dari file CSV secara transaksional',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Supplier', 'url' => site_url('/suppliers')],
                ['label' => 'Import CSV'],
            ],
        ]);
    }

    public function importTemplate()
    {
        $fp = fopen('php://temp', 'w+');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, ['code', 'name', 'contact_name', 'phone', 'email', 'address', 'notes', 'is_active']);
        fputcsv($fp, ['SUP-CONTOH-01', 'PT Sumber Makmur', 'Budi Santoso', '08123456789', 'order@sumbermakmur.example', 'Jl. Industri No. 1', 'Pengiriman Senin-Jumat', '1']);
        fputcsv($fp, ['SUP-CONTOH-02', 'CV Jaya Abadi', 'Siti Aminah', '08129876543', '', 'Kawasan Pergudangan A', '', '1']);
        rewind($fp);
        $csv = (string) stream_get_contents($fp);
        fclose($fp);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template-import-supplier.csv"')
            ->setBody($csv);
    }

    public function import()
    {
        $parsed = $this->readValidatedCsvUpload(['code', 'name']);
        if ($parsed['error'] !== null) {
            return redirect()->to('/suppliers/import')->with('error', $parsed['error']);
        }

        $headerMap     = $parsed['headerMap'];
        $existingCodes = [];
        foreach ($this->supplierModel->select('code')->withDeleted()->findAll() as $s) {
            $existingCodes[strtoupper(trim((string) $s['code']))] = true;
        }

        $seenInCsv  = [];
        $rowsToSave = [];
        $errors     = [];

        foreach ($parsed['rows'] as $entry) {
            $lineNum = $entry['line'];
            $row     = $entry['data'];
            $get     = static fn (string $k): string => isset($headerMap[$k]) ? trim((string) ($row[$headerMap[$k]] ?? '')) : '';

            $code    = $get('code');
            $name    = $get('name');
            $contact = $get('contact_name');
            $phone   = $get('phone');
            $email   = $get('email');
            $address = $get('address');
            $notes   = $get('notes');
            $actRaw  = $get('is_active');

            $codeKey = strtoupper($code);
            if ($code === '' || mb_strlen($code) > 50) {
                $errors[] = "Baris {$lineNum}: kode supplier wajib diisi (maks. 50 karakter).";
            } elseif (isset($seenInCsv[$codeKey])) {
                $errors[] = "Baris {$lineNum}: kode supplier '{$code}' duplikat di dalam file CSV.";
            } elseif (isset($existingCodes[$codeKey])) {
                $errors[] = "Baris {$lineNum}: kode supplier '{$code}' sudah terdaftar di database.";
            } else {
                $seenInCsv[$codeKey] = true;
            }

            if (mb_strlen($name) < 2 || mb_strlen($name) > 150) {
                $errors[] = "Baris {$lineNum}: nama supplier wajib 2–150 karakter.";
            }

            if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Baris {$lineNum}: format email '{$email}' tidak valid.";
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
                    'code'         => $code,
                    'name'         => $name,
                    'contact_name' => $contact !== '' ? $contact : null,
                    'phone'        => $phone !== '' ? $phone : null,
                    'email'        => $email !== '' ? $email : null,
                    'address'      => $address !== '' ? $address : null,
                    'notes'        => $notes !== '' ? $notes : null,
                    'is_active'    => $isActive,
                ];
            }
        }

        if (! empty($errors)) {
            $shown = array_slice($errors, 0, 20);
            if (count($errors) > 20) {
                $shown[] = '...dan ' . (count($errors) - 20) . ' error lainnya.';
            }

            return redirect()->to('/suppliers/import')->with('import_errors', $shown);
        }

        if (empty($rowsToSave)) {
            return redirect()->to('/suppliers/import')->with('error', 'Tidak ada baris data supplier yang dapat diimpor.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            foreach ($rowsToSave as $payload) {
                if (! $this->supplierModel->insert($payload)) {
                    throw new \RuntimeException('Gagal menyimpan supplier ' . $payload['code'] . '.');
                }
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi import supplier gagal diselesaikan.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/suppliers/import')->with('error', 'Import dibatalkan: ' . $e->getMessage());
        }

        return redirect()->to('/suppliers')->with('success', 'Berhasil mengimpor ' . count($rowsToSave) . ' supplier.');
    }
}
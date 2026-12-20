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
}
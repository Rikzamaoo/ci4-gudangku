<?php
namespace App\Controllers;
use App\Models\UnitModel;

class Units extends BaseController
{
    protected $unitModel;

    public function __construct()
    {
        $this->unitModel = new UnitModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('search');
        $builder = $this->unitModel;

        if ($keyword) {
            $builder->groupStart()
                    ->like('name', $keyword)
                    ->orLike('code', $keyword)
                    ->groupEnd();
        }

        $data = [
            'title'       => 'Data Satuan',
            'subtitle'    => 'Kelola unit pengukuran barang seperti Pcs, Box, Kg, atau Liter',
            'unit'        => null,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Satuan'],
            ],
            'units'       => $builder->orderBy('id', 'DESC')->paginate(10, 'default'),
            'pager'       => $this->unitModel->pager,
            'search'      => $keyword,
        ];
        return view('units/index', $data);
    }

    public function new()
    {
        return view('units/form', [
            'title'       => 'Tambah Satuan',
            'subtitle'    => 'Tambahkan satuan ukur baru untuk master data barang',
            'unit'        => null,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Satuan', 'url' => site_url('/units')],
                ['label' => 'Tambah Satuan'],
            ],
        ]);
    }

    public function create()
    {
        $rules = [
            'code' => 'required|is_unique[units.code]',
            'name' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->unitModel->save([
            'code'      => $this->request->getPost('code'),
            'name'      => $this->request->getPost('name'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/units')->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $unit = $this->unitModel->find($id);
        if (!$unit) {
            return redirect()->to('/units')->with('error', 'Data satuan tidak ditemukan.');
        }

        $data = [
            'title'       => 'Edit Satuan',
            'subtitle'    => 'Perbarui kode, nama, atau status aktif satuan barang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Data Satuan', 'url' => site_url('/units')],
                ['label' => 'Edit Satuan'],
            ],
            'unit'        => $unit,
        ];

        if (!$data['unit']) {
            return redirect()->to('/units')->with('error', 'Data satuan tidak ditemukan.');
        }

        return view('units/form', $data);
    }

    public function update($id)
    {
        $rules = [
            'code' => "required|is_unique[units.code,id,{$id}]",
            'name' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->unitModel->update($id, [
            'code'      => $this->request->getPost('code'),
            'name'      => $this->request->getPost('name'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/units')->with('success', 'Satuan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $db   = \Config\Database::connect();
        $used = (int) $db->table('products')
            ->where('unit_id', (int) $id)
            ->where('deleted_at', null)
            ->countAllResults();

        if ($used > 0) {
            return redirect()->to('/units')->with(
                'error',
                "Satuan tidak dapat dihapus karena masih digunakan oleh {$used} produk aktif."
            );
        }

        $this->unitModel->delete($id);
        return redirect()->to('/units')->with('success', 'Satuan berhasil dihapus.');
    }
}
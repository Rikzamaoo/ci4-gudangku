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
            'subtitle'    => 'Kelola satuan ukur barang (pcs, box, kg, dll.)',
            'breadcrumbs' => [['label' => 'Satuan']],
            'units'       => $builder->paginate(10, 'default'),
            'pager'       => $this->unitModel->pager,
            'search'      => $keyword
        ];
        return view('units/index', $data);
    }

    public function new()
    {
        return view('units/form', [
            'title'       => 'Tambah Satuan',
            'subtitle'    => 'Tambahkan satuan ukur baru untuk barang',
            'breadcrumbs' => [
                ['label' => 'Satuan', 'url' => site_url('/units')],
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
        $data = [
            'title'       => 'Edit Satuan',
            'subtitle'    => 'Perbarui kode, nama, atau status satuan',
            'breadcrumbs' => [
                ['label' => 'Satuan', 'url' => site_url('/units')],
                ['label' => 'Edit Satuan'],
            ],
            'unit'        => $this->unitModel->find($id)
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
        $this->unitModel->delete($id);
        return redirect()->to('/units')->with('success', 'Satuan berhasil dihapus.');
    }
}
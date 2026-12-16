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
            'subtitle'    => 'Kelompokkan barang berdasarkan kategori inventaris',
            'breadcrumbs' => [['label' => 'Kategori']],
            'categories'  => $builder->paginate(10, 'default'),
            'pager'       => $this->categoryModel->pager,
            'search'      => $keyword
        ];
        return view('categories/index', $data);
    }

    public function new()
    {
        return view('categories/form', [
            'title'       => 'Tambah Kategori',
            'subtitle'    => 'Buat kategori baru untuk pengelompokan barang',
            'breadcrumbs' => [
                ['label' => 'Kategori', 'url' => site_url('/categories')],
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
        $data = [
            'title'       => 'Edit Kategori',
            'subtitle'    => 'Perbarui nama, kode, atau status aktif kategori',
            'breadcrumbs' => [
                ['label' => 'Kategori', 'url' => site_url('/categories')],
                ['label' => 'Edit Kategori'],
            ],
            'category'    => $this->categoryModel->find($id)
        ];

        if (!$data['category']) {
            return redirect()->to('/categories')->with('error', 'Data tidak ditemukan.');
        }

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
        $this->categoryModel->delete($id);
        return redirect()->to('/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
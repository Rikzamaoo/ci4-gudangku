<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data = [
            'title'       => 'Dashboard',
            'totalProduk' => $db->table('products')->where('deleted_at', null)->countAllResults(),
            'totalKat'    => $db->table('categories')->where('deleted_at', null)->countAllResults(),
            'totalSup'    => $db->table('suppliers')->where('deleted_at', null)->countAllResults(),
            'totalMasuk'  => $db->table('stock_ins')->where('status','posted')->countAllResults(),
            'totalKeluar' => $db->table('stock_outs')->where('status','posted')->countAllResults(),
        ];
        return view('dashboard/index', $data);
    }
}
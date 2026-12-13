<?php
namespace App\Controllers;

class ComingSoon extends BaseController
{
    public function index()
    {
        return view('errors/coming_soon', ['title' => 'Segera Hadir']);
    }
}
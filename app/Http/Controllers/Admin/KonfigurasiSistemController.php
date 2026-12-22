<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class KonfigurasiSistemController extends Controller
{
    public function index()
    {
        $config = ['nama_peron' => 'SiPeron Riau Utama', 'zona_waktu' => 'Asia/Jakarta', 'auto_potong' => true, 'maintenance' => false];
        return view('admin.konfigurasi-sistem.index', compact('config'));
    }
}
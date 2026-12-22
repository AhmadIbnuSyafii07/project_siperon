<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class KebijakanPinjamanController extends Controller
{
    public function index()
    {
        $kebijakan = [
            'bunga_flat' => 2,
            'plafon_maks' => 10000000,
            'tenor_maks' => 6,
            'potongan_maks' => 30,
            'denda_persen' => 1,
        ];

        return view('admin.kebijakan-pinjaman.index', compact('kebijakan'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PetaniController extends Controller
{
    public function index()
    {
        $petani = [
            ['kode' => 'PTN-001', 'nama' => 'H. Darwis', 'nik' => '1471011208750001', 'hp' => '0812-7001-1101', 'blok' => 'Blok A', 'luas' => '4.5', 'piutang' => 'Rp0', 'status' => 'aktif'],
            ['kode' => 'PTN-002', 'nama' => 'Siti Aminah', 'nik' => '1471015503880004', 'hp' => '0813-6540-2219', 'blok' => 'Blok B', 'luas' => '2.8', 'piutang' => 'Rp2.100.000', 'status' => 'aktif'],
            ['kode' => 'PTN-003', 'nama' => 'Joko Pranowo', 'nik' => '1471021809820002', 'hp' => '0852-7890-3345', 'blok' => 'Blok C', 'luas' => '3.2', 'piutang' => 'Rp3.500.000', 'status' => 'aktif'],
            ['kode' => 'PTN-004', 'nama' => 'Lestari', 'nik' => '1471036011900009', 'hp' => '0821-7112-8801', 'blok' => 'Blok A', 'luas' => '1.9', 'piutang' => 'Rp0', 'status' => 'nonaktif'],
        ];

        return view('admin.petani.index', compact('petani'));
    }
}
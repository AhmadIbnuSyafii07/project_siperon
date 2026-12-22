<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PinjamanController extends Controller
{
    public function index()
    {
        $pengajuan = [
            ['kode' => 'PJM-104', 'petani' => 'Siti Aminah', 'blok' => 'Blok B', 'nominal' => 3000000, 'tenor' => 3, 'tujuan' => 'Pupuk & herbisida', 'status' => 'menunggu'],
            ['kode' => 'PJM-105', 'petani' => 'Joko Pranowo', 'blok' => 'Blok C', 'nominal' => 5000000, 'tenor' => 6, 'tujuan' => 'Perbaikan akses jalan kebun', 'status' => 'menunggu'],
            ['kode' => 'PJM-106', 'petani' => 'Lestari', 'blok' => 'Blok A', 'nominal' => 2000000, 'tenor' => 2, 'tujuan' => 'Biaya panen darurat', 'status' => 'menunggu'],
            ['kode' => 'PJM-091', 'petani' => 'H. Darwis', 'blok' => 'Blok A', 'nominal' => 4000000, 'tenor' => 4, 'tujuan' => 'Alat panen & karung', 'status' => 'disetujui'],
        ];

        return view('admin.pinjaman.index', compact('pengajuan'));
    }
}
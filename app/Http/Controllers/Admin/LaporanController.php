<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', '2026-12-01');
        $to = $request->input('to', '2026-12-23');

        $ringkasan = [
            'volume' => '48,2 ton',
            'bruto' => 'Rp120,5 jt',
            'potongan' => 'Rp24,8 jt',
            'piutang' => 'Rp186 jt',
        ];

        $chartDays = [
            ['label' => 'Sen', 'pct' => 62, 'peak' => false],
            ['label' => 'Sel', 'pct' => 78, 'peak' => false],
            ['label' => 'Rab', 'pct' => 58, 'peak' => false],
            ['label' => 'Kam', 'pct' => 86, 'peak' => false],
            ['label' => 'Jum', 'pct' => 81, 'peak' => false],
            ['label' => 'Sab', 'pct' => 92, 'peak' => false],
            ['label' => 'Min', 'pct' => 100, 'peak' => true],
        ];

        $laporanTbs = [
            ['kode' => 'TBS-20261221-01', 'tanggal' => '21 Des 2026', 'petani' => 'H. Darwis', 'berat' => '4,8 ton', 'harga' => 'Rp2.500/kg', 'total' => 'Rp12.000.000', 'status' => 'selesai'],
            ['kode' => 'TBS-20261220-04', 'tanggal' => '20 Des 2026', 'petani' => 'Siti Aminah', 'berat' => '3,2 ton', 'harga' => 'Rp2.450/kg', 'total' => 'Rp7.840.000', 'status' => 'selesai'],
            ['kode' => 'TBS-20261219-02', 'tanggal' => '19 Des 2026', 'petani' => 'Joko Pranowo', 'berat' => '2,9 ton', 'harga' => 'Rp2.450/kg', 'total' => 'Rp7.105.000', 'status' => 'pending'],
        ];

        $laporanPinjaman = [
            ['kode' => 'PJM-091', 'petani' => 'Siti Aminah', 'pokok' => 'Rp3.000.000', 'potongan' => 'Rp900.000', 'sisa' => 'Rp2.100.000', 'status' => 'aktif'],
            ['kode' => 'PJM-088', 'petani' => 'Joko Pranowo', 'pokok' => 'Rp5.000.000', 'potongan' => 'Rp1.500.000', 'sisa' => 'Rp3.500.000', 'status' => 'aktif'],
            ['kode' => 'PJM-074', 'petani' => 'Lestari', 'pokok' => 'Rp2.000.000', 'potongan' => 'Rp2.000.000', 'sisa' => 'Rp0', 'status' => 'lunas'],
        ];

        return view('admin.laporan.index', compact(
            'from',
            'to',
            'ringkasan',
            'chartDays',
            'laporanTbs',
            'laporanPinjaman'
        ));
    }
}
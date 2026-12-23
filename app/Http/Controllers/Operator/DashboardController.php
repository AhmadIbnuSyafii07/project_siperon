<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $modules = [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'active' => true, 'locked' => false],
            ['key' => 'booking', 'label' => 'Antrean Booking', 'active' => false, 'locked' => true],
            ['key' => 'timbang', 'label' => 'Penimbangan TBS', 'active' => false, 'locked' => true],
            ['key' => 'sortasi', 'label' => 'Sortasi & Grading', 'active' => false, 'locked' => true],
            ['key' => 'bayar', 'label' => 'Pembayaran TBS', 'active' => false, 'locked' => true],
            ['key' => 'cair', 'label' => 'Pencairan Pinjaman', 'active' => false, 'locked' => true],
            ['key' => 'cicilan', 'label' => 'Cicilan Manual', 'active' => false, 'locked' => true],
            ['key' => 'petani', 'label' => 'Data Petani', 'active' => false, 'locked' => true],
            ['key' => 'riwayat', 'label' => 'Riwayat Transaksi', 'active' => false, 'locked' => true],
            ['key' => 'laporan', 'label' => 'Laporan Harian', 'active' => false, 'locked' => true],
        ];

        $rows = [
            ['tiket' => 'TKT-01', 'jam' => '07:20', 'inisial' => 'HD', 'petani' => 'H. Darwis', 'kebun' => 'Blok A (4,5 ha)', 'bruto' => 3200, 'tara' => 1200, 'sortasi' => 2.0, 'potongan' => 1470000, 'bersih' => 3430000, 'status' => 'selesai', 'piutang' => 3630000],
            ['tiket' => 'TKT-02', 'jam' => '08:05', 'inisial' => 'SA', 'petani' => 'Siti Aminah', 'kebun' => 'Blok B (2,8 ha)', 'bruto' => 1850, 'tara' => 650, 'sortasi' => 1.5, 'potongan' => 0, 'bersih' => 2955000, 'status' => 'diproses', 'piutang' => 2100000],
            ['tiket' => 'TKT-03', 'jam' => '09:00', 'inisial' => 'JP', 'petani' => 'Joko Pranowo', 'kebun' => 'Blok C (3,2 ha)', 'bruto' => 0, 'tara' => 0, 'sortasi' => 0, 'potongan' => 0, 'bersih' => 0, 'status' => 'menunggu', 'piutang' => 3500000],
            ['tiket' => 'TKT-04', 'jam' => '09:30', 'inisial' => 'L', 'petani' => 'Lestari', 'kebun' => 'Blok A (1,9 ha)', 'bruto' => 0, 'tara' => 0, 'sortasi' => 0, 'potongan' => 0, 'bersih' => 0, 'status' => 'menunggu', 'piutang' => 1500000],
        ];

        return view('operator.dashboard', compact('modules', 'rows'));
    }
}
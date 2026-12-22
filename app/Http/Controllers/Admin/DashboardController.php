<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $summary = [
            'pembelian_bulan_ini' => '48,2 ton',
            'pertumbuhan_bulan' => '+8% dari bulan lalu',
            'total_piutang' => 'Rp186 jt',
            'pinjaman_aktif_info' => '24 pinjaman aktif',
            'petani_aktif' => 124,
            'menunggu_verifikasi_info' => '3 menunggu verifikasi',
            'pinjaman_menunggu' => 5,
        ];

        $chart7Hari = [
            ['label' => 'Sen', 'value' => 6.2, 'highlight' => false],
            ['label' => 'Sel', 'value' => 8.1, 'highlight' => false],
            ['label' => 'Rab', 'value' => 5.8, 'highlight' => false],
            ['label' => 'Kam', 'value' => 9.0, 'highlight' => false],
            ['label' => 'Jum', 'value' => 8.4, 'highlight' => false],
            ['label' => 'Sab', 'value' => 10.2, 'highlight' => false],
            ['label' => 'Min', 'value' => 9.8, 'highlight' => true],
        ];

        $hargaHarian = [
            ['tanggal' => '21 Des 2026', 'harga' => 'Rp2.500'],
            ['tanggal' => '20 Des 2026', 'harga' => 'Rp2.450'],
            ['tanggal' => '19 Des 2026', 'harga' => 'Rp2.450'],
        ];

        $pengajuanPinjaman = [
            ['petani' => 'Siti Aminah', 'nominal' => 'Rp3.000.000', 'tenor' => '3 bln'],
            ['petani' => 'Joko Pranowo', 'nominal' => 'Rp5.000.000', 'tenor' => '6 bln'],
            ['petani' => 'Lestari', 'nominal' => 'Rp2.000.000', 'tenor' => '2 bln'],
        ];

        $kebijakan = [
            'bunga_flat' => '2% / bulan',
            'plafon_maks' => 'Rp10.000.000',
            'tenor_maks' => '6 bulan',
            'potongan_maks' => 'maks 30%',
            'denda' => '1%',
        ];

        $verifikasiPetani = [
            ['nama' => 'Budi Hartono', 'info' => 'KTP terunggah'],
            ['nama' => 'Rahmat', 'info' => 'KTP terunggah'],
        ];

        $pengumuman = [
            'Peron libur 25 Desember',
            'Harga naik mulai hari ini',
        ];

        return view('admin.dashboard', compact(
            'summary',
            'chart7Hari',
            'hargaHarian',
            'pengajuanPinjaman',
            'kebijakan',
            'verifikasiPetani',
            'pengumuman'
        ));
    }
}
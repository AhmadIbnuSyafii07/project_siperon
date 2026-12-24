<?php

namespace App\Http\Controllers\Petani;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $sessionPetani = $request->session()->get('auth_petani_session', []);

        $namaPetani = $user->name ?? ($sessionPetani['nama'] ?? 'Pak Budi');
        $statusVerifikasi = $user->status ?? ($sessionPetani['status'] ?? 'aktif');

        $hargaHariIni = 2500;
        $selisihHarga = 50;

        $trenHarga = [
            ['label' => 'Sen', 'harga' => 2380],
            ['label' => 'Sel', 'harga' => 2410],
            ['label' => 'Rab', 'harga' => 2395],
            ['label' => 'Kam', 'harga' => 2450],
            ['label' => 'Jum', 'harga' => 2440],
            ['label' => 'Sab', 'harga' => 2480],
            ['label' => 'Hari ini', 'harga' => $hargaHariIni],
        ];

        $kebunList = [
            ['nama' => 'Mekar Jaya', 'luas' => 2.5, 'umur' => 8, 'blok' => 'Blok A', 'siap_panen' => 'Siap 3 hari lagi'],
            ['nama' => 'Sido Rukun', 'luas' => 2.0, 'umur' => 5, 'blok' => 'Blok B', 'siap_panen' => 'Pantau matang'],
            ['nama' => 'Harapan', 'luas' => 1.0, 'umur' => 3, 'blok' => 'Blok D', 'siap_panen' => 'Perawatan'],
        ];

        $penjualanTerakhir = [
            'tiket' => 'TKT-204',
            'tanggal' => '21 Des 2026',
            'netto_kg' => 1960,
            'potongan_pinjaman' => 1470000,
            'diterima' => 3430000,
            'grading' => 'Grade A (94%)',
        ];

        $pinjaman = [
            'sisa_pokok' => 3630000,
            'persen_lunas' => 27,
            'potongan_otomatis_pct' => 30,
        ];

        $jadwalKabar = [
            ['tipe' => 'jadwal', 'judul' => 'Jual TBS besok', 'meta' => 'Kebun Mekar Jaya · 08.00 WIB', 'badge' => '2 ton'],
            ['tipe' => 'info', 'judul' => 'Peron libur 1 Januari', 'meta' => 'Pengumuman Admin', 'badge' => 'Info'],
            ['tipe' => 'notif', 'judul' => 'Pembayaran diterima', 'meta' => 'Potongan pinjaman sudah tercatat', 'badge' => 'Baru'],
        ];

        return view('petani.dashboard', compact(
            'namaPetani',
            'statusVerifikasi',
            'hargaHariIni',
            'selisihHarga',
            'trenHarga',
            'kebunList',
            'penjualanTerakhir',
            'pinjaman',
            'jadwalKabar'
        ));
    }
}
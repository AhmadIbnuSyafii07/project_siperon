<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class PengumumanController extends Controller
{
    public function index()
    {
        $items = [
            ['judul' => 'Jadwal Tutup Timbangan Akhir Tahun', 'target' => 'Petani & Operator', 'tanggal' => '21 Des 2026', 'pinned' => 1, 'isi' => 'Penerimaan TBS dibuka hingga pukul 16.00 WIB pada 31 Desember 2026.'],
            ['judul' => 'Pembaruan Plafon Pinjaman Musim Panen', 'target' => 'Mitra Petani', 'tanggal' => '18 Des 2026', 'pinned' => 0, 'isi' => 'Pengajuan pinjaman pupuk kini diproses maksimal 1x24 jam setelah verifikasi blok.'],
        ];
        return view('admin.pengumuman.index', compact('items'));
    }
}
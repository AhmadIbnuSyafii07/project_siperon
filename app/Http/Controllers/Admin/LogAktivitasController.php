<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class LogAktivitasController extends Controller
{
    public function index()
    {
        $logs = [
            ['waktu' => '23 Des 2026 03:05', 'aktor' => 'Bu Rina (Admin)', 'level' => 'audit', 'aksi' => 'Memperbarui harga TBS harian menjadi Rp2.500/kg'],
            ['waktu' => '22 Des 2026 17:40', 'aktor' => 'Rizky Pratama', 'level' => 'info', 'aksi' => 'Mencatat setoran TBS kode TBS-20261222-09 (3,2 ton)'],
            ['waktu' => '22 Des 2026 14:12', 'aktor' => 'Sistem', 'level' => 'peringatan', 'aksi' => 'Percobaan login gagal pada akun operator tidak aktif'],
        ];
        return view('admin.log-aktivitas.index', compact('logs'));
    }
}
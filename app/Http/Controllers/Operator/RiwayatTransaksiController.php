<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RiwayatTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $payments = session()->get('operator_pembayaran_tbs', []);
        $loans = session()->get('operator_pencairan_pinjaman', []);
        $installments = session()->get('operator_cicilan_manual', []);

        $rows = [];

        foreach ($payments as $p) {
            $rows[] = [
                'kode' => $p['tiket'],
                'jam' => $p['jam'] ?? '08:00',
                'inisial' => $p['inisial'] ?? 'PT',
                'petani' => $p['petani'],
                'jenis' => 'pembayaran_tbs',
                'jenis_label' => 'Pembayaran TBS',
                'nominal' => (int) ($p['bersih_rp'] ?? 0),
                'metode' => $p['metode'] ?? 'tunai',
                'status' => ($p['status'] ?? '') === 'lunas' ? 'selesai' : 'menunggu',
                'status_label' => ($p['status'] ?? '') === 'lunas' ? 'Lunas' : 'Belum dibayar',
            ];
        }

        foreach ($loans as $l) {
            $isDone = ($l['status'] ?? '') === 'dicairkan';
            $rows[] = [
                'kode' => $l['kode'],
                'jam' => $l['tanggal'] ?? '23 Des 2026',
                'inisial' => $l['inisial'] ?? 'PT',
                'petani' => $l['petani'],
                'jenis' => 'pencairan_pinjaman',
                'jenis_label' => 'Pencairan Pinjaman',
                'nominal' => (int) ($l['nominal_cair'] ?? 0),
                'metode' => $l['metode'] ?? 'transfer',
                'status' => $isDone ? 'selesai' : 'menunggu',
                'status_label' => $isDone ? 'Dicairkan' : 'Siap cair',
            ];
        }

        foreach ($installments as $c) {
            $rows[] = [
                'kode' => $c['kode'],
                'jam' => $c['jam'] ?? '09:00',
                'inisial' => $c['inisial'] ?? 'PT',
                'petani' => $c['petani'],
                'jenis' => 'cicilan_manual',
                'jenis_label' => 'Cicilan Manual',
                'nominal' => (int) ($c['nominal'] ?? 0),
                'metode' => $c['metode'] ?? 'tunai',
                'status' => 'selesai',
                'status_label' => 'Masuk',
            ];
        }

        if (empty($rows)) {
            $rows = [
                [
                    'kode' => 'TKT-01',
                    'jam' => '07:20',
                    'inisial' => 'HD',
                    'petani' => 'H. Darwis',
                    'jenis' => 'pembayaran_tbs',
                    'jenis_label' => 'Pembayaran TBS',
                    'nominal' => 4425000,
                    'metode' => 'transfer',
                    'status' => 'selesai',
                    'status_label' => 'Lunas',
                ],
                [
                    'kode' => 'PJM-104',
                    'jam' => '23 Des 2026',
                    'inisial' => 'SA',
                    'petani' => 'Siti Aminah',
                    'jenis' => 'pencairan_pinjaman',
                    'jenis_label' => 'Pencairan Pinjaman',
                    'nominal' => 3000000,
                    'metode' => 'transfer',
                    'status' => 'menunggu',
                    'status_label' => 'Siap cair',
                ],
                [
                    'kode' => 'CCL-01',
                    'jam' => '08:15',
                    'inisial' => 'HD',
                    'petani' => 'H. Darwis',
                    'jenis' => 'cicilan_manual',
                    'jenis_label' => 'Cicilan Manual',
                    'nominal' => 500000,
                    'metode' => 'tunai',
                    'status' => 'selesai',
                    'status_label' => 'Masuk',
                ],
            ];
        }

        return view('operator.riwayat-transaksi', compact('rows'));
    }
}
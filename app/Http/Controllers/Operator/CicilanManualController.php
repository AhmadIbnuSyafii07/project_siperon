<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CicilanManualController extends Controller
{
    public function index()
    {
        $installments = session()->get('operator_cicilan_manual', [
            [
                'kode' => 'CCL-01',
                'jam' => '08:15',
                'inisial' => 'HD',
                'petani' => 'H. Darwis',
                'pinjaman_kode' => 'PJM-102',
                'sisa_sebelum' => 4000000,
                'nominal' => 500000,
                'sisa_sesudah' => 3500000,
                'metode' => 'tunai',
            ],
        ]);

        $loans = session()->get('operator_pencairan_pinjaman', [
            ['kode' => 'PJM-102', 'petani' => 'H. Darwis', 'sisa_pinjaman' => 3500000],
            ['kode' => 'PJM-104', 'petani' => 'Siti Aminah', 'sisa_pinjaman' => 3000000],
            ['kode' => 'PJM-105', 'petani' => 'Joko Pranowo', 'sisa_pinjaman' => 5000000],
        ]);

        return view('operator.cicilan-manual', compact('installments', 'loans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pinjaman_kode' => 'required|string|max:30',
            'nominal' => 'required|numeric|min:1000',
            'metode' => 'required|in:tunai,transfer',
        ]);

        $loans = session()->get('operator_pencairan_pinjaman', []);
        $petani = 'Petani';
        $sisaSebelum = 0;
        $sisaSesudah = 0;

        foreach ($loans as &$loan) {
            if ($loan['kode'] === $data['pinjaman_kode']) {
                $petani = $loan['petani'];
                $sisaSebelum = (int) $loan['sisa_pinjaman'];
                $bayar = min($sisaSebelum, (int) round((float) $data['nominal']));
                $sisaSesudah = max(0, $sisaSebelum - $bayar);
                $loan['sisa_pinjaman'] = $sisaSesudah;
                $data['nominal'] = $bayar;
                break;
            }
        }
        unset($loan);
        session()->put('operator_pencairan_pinjaman', $loans);

        $inisial = collect(preg_split('/\s+/', trim($petani)))
            ->filter()
            ->take(2)
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->implode('') ?: 'PT';

        $installments = session()->get('operator_cicilan_manual', []);
        $record = [
            'kode' => 'CCL-0' . (count($installments) + 1),
            'jam' => now('Asia/Jakarta')->format('H:i'),
            'inisial' => $inisial,
            'petani' => $petani,
            'pinjaman_kode' => $data['pinjaman_kode'],
            'sisa_sebelum' => $sisaSebelum,
            'nominal' => (int) $data['nominal'],
            'sisa_sesudah' => $sisaSesudah,
            'metode' => $data['metode'],
        ];

        array_unshift($installments, $record);
        session()->put('operator_cicilan_manual', $installments);

        return response()->json(['ok' => true, 'item' => $record], 201);
    }
}
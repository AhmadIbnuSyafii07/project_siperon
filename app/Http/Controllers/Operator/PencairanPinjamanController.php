<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PencairanPinjamanController extends Controller
{
    public function index()
    {
        $loans = session()->get('operator_pencairan_pinjaman', [
            [
                'kode' => 'PJM-104',
                'tanggal' => '23 Des 2026',
                'inisial' => 'SA',
                'petani' => 'Siti Aminah',
                'kebun' => 'Blok B',
                'plafon' => 5000000,
                'nominal_cair' => 3000000,
                'sisa_pinjaman' => 3000000,
                'metode' => 'transfer',
                'status' => 'siap_cair',
            ],
            [
                'kode' => 'PJM-105',
                'tanggal' => '23 Des 2026',
                'inisial' => 'JP',
                'petani' => 'Joko Pranowo',
                'kebun' => 'Blok C',
                'plafon' => 7500000,
                'nominal_cair' => 5000000,
                'sisa_pinjaman' => 5000000,
                'metode' => 'tunai',
                'status' => 'siap_cair',
            ],
            [
                'kode' => 'PJM-102',
                'tanggal' => '20 Des 2026',
                'inisial' => 'HD',
                'petani' => 'H. Darwis',
                'kebun' => 'Blok A',
                'plafon' => 6000000,
                'nominal_cair' => 4000000,
                'sisa_pinjaman' => 3500000,
                'metode' => 'transfer',
                'status' => 'dicairkan',
            ],
        ]);

        return view('operator.pencairan-pinjaman', compact('loans'));
    }

    public function disburse(Request $request, string $kode)
    {
        $data = $request->validate([
            'metode' => 'required|in:tunai,transfer',
            'catatan' => 'nullable|string|max:200',
        ]);

        $loans = session()->get('operator_pencairan_pinjaman', []);
        $updated = null;

        foreach ($loans as &$loan) {
            if ($loan['kode'] === $kode) {
                $loan['metode'] = $data['metode'];
                $loan['catatan'] = $data['catatan'] ?? '';
                $loan['status'] = 'dicairkan';
                $loan['tanggal_cair'] = now('Asia/Jakarta')->format('d M Y H:i');
                $updated = $loan;
                break;
            }
        }
        unset($loan);

        session()->put('operator_pencairan_pinjaman', $loans);

        return response()->json(['ok' => true, 'item' => $updated]);
    }
}
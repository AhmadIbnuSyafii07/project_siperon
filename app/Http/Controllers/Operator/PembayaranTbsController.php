<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PembayaranTbsController extends Controller
{
    private const HARGA_PER_KG = 2500;

    public function index()
    {
        $payments = session()->get('operator_pembayaran_tbs', [
            [
                'tiket' => 'TKT-01',
                'jam' => '07:20',
                'inisial' => 'HD',
                'petani' => 'H. Darwis',
                'kebun' => 'Blok A',
                'grade' => 'A',
                'netto_akhir' => 1970,
                'bruto_rp' => 4925000,
                'potongan_pinjaman' => 500000,
                'bersih_rp' => 4425000,
                'metode' => 'transfer',
                'status' => 'lunas',
            ],
            [
                'tiket' => 'TKT-02',
                'jam' => '08:05',
                'inisial' => 'SA',
                'petani' => 'Siti Aminah',
                'kebun' => 'Blok B',
                'grade' => 'B',
                'netto_akhir' => 1164,
                'bruto_rp' => 2910000,
                'potongan_pinjaman' => 600000,
                'bersih_rp' => 2310000,
                'metode' => 'tunai',
                'status' => 'belum_dibayar',
            ],
            [
                'tiket' => 'TKT-03',
                'jam' => '09:00',
                'inisial' => 'JP',
                'petani' => 'Joko Pranowo',
                'kebun' => 'Blok C',
                'grade' => 'B',
                'netto_akhir' => 1500,
                'bruto_rp' => 3750000,
                'potongan_pinjaman' => 0,
                'bersih_rp' => 3750000,
                'metode' => 'tunai',
                'status' => 'belum_dibayar',
            ],
        ]);

        return view('operator.pembayaran-tbs', [
            'payments' => $payments,
            'hargaPerKg' => self::HARGA_PER_KG,
        ]);
    }

    public function pay(Request $request, string $tiket)
    {
        $data = $request->validate([
            'metode' => 'required|in:tunai,transfer',
            'potongan_pinjaman' => 'required|numeric|min:0',
        ]);

        $payments = session()->get('operator_pembayaran_tbs', []);
        $updated = null;

        foreach ($payments as &$p) {
            if ($p['tiket'] === $tiket) {
                $brutoRp = (int) $p['bruto_rp'];
                $potongan = min((int) round((float) $data['potongan_pinjaman']), $brutoRp);
                $p['potongan_pinjaman'] = $potongan;
                $p['bersih_rp'] = max(0, $brutoRp - $potongan);
                $p['metode'] = $data['metode'];
                $p['status'] = 'lunas';
                $updated = $p;
                break;
            }
        }
        unset($p);

        session()->put('operator_pembayaran_tbs', $payments);

        return response()->json(['ok' => true, 'item' => $updated]);
    }
}
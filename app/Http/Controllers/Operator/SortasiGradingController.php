<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SortasiGradingController extends Controller
{
    private const HARGA_PER_KG = 2500;

    public function index()
    {
        $items = session()->get('operator_sortasi_grading', [
            [
                'tiket' => 'TKT-01',
                'jam' => '07:20',
                'inisial' => 'HD',
                'petani' => 'H. Darwis',
                'kebun' => 'Blok A',
                'netto_awal' => 2000,
                'grade' => 'A',
                'sortasi_persen' => 1.5,
                'netto_akhir' => 1970,
                'status' => 'selesai',
            ],
            [
                'tiket' => 'TKT-02',
                'jam' => '08:05',
                'inisial' => 'SA',
                'petani' => 'Siti Aminah',
                'kebun' => 'Blok B',
                'netto_awal' => 1200,
                'grade' => 'B',
                'sortasi_persen' => 3.0,
                'netto_akhir' => 1164,
                'status' => 'diproses',
            ],
            [
                'tiket' => 'TKT-03',
                'jam' => '09:00',
                'inisial' => 'JP',
                'petani' => 'Joko Pranowo',
                'kebun' => 'Blok C',
                'netto_awal' => 1500,
                'grade' => 'B',
                'sortasi_persen' => 0.0,
                'netto_akhir' => 1500,
                'status' => 'menunggu',
            ],
        ]);

        return view('operator.sortasi-grading', [
            'items' => $items,
            'hargaPerKg' => self::HARGA_PER_KG,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tiket' => 'required|string|max:30',
            'petani' => 'required|string|max:120',
            'kebun' => 'required|string|max:80',
            'netto_awal' => 'required|numeric|min:1',
            'grade' => 'required|in:A,B,C',
            'sortasi_persen' => 'required|numeric|min:0|max:50',
        ]);

        $items = session()->get('operator_sortasi_grading', []);
        $record = $this->buildRecord($data, $data['tiket']);
        array_unshift($items, $record);
        session()->put('operator_sortasi_grading', $items);
        $this->syncToPembayaran($record);

        return response()->json(['ok' => true, 'item' => $record], 201);
    }

    public function update(Request $request, string $tiket)
    {
        $data = $request->validate([
            'grade' => 'required|in:A,B,C',
            'sortasi_persen' => 'required|numeric|min:0|max:50',
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $items = session()->get('operator_sortasi_grading', []);
        $updated = null;

        foreach ($items as &$item) {
            if ($item['tiket'] === $tiket) {
                $nettoAwal = (float) $item['netto_awal'];
                $sortasi = (float) $data['sortasi_persen'];
                $item['grade'] = $data['grade'];
                $item['sortasi_persen'] = $sortasi;
                $item['netto_akhir'] = (int) round($nettoAwal * (1 - $sortasi / 100));
                $item['status'] = $data['status'];
                $updated = $item;
                break;
            }
        }
        unset($item);

        session()->put('operator_sortasi_grading', $items);
        if ($updated) {
            $this->syncToPembayaran($updated);
        }

        return response()->json(['ok' => true, 'item' => $updated]);
    }

    private function buildRecord(array $data, string $tiket): array
    {
        $nettoAwal = (int) round((float) $data['netto_awal']);
        $sortasi = (float) $data['sortasi_persen'];
        $nettoAkhir = (int) round($nettoAwal * (1 - $sortasi / 100));
        $inisial = collect(preg_split('/\s+/', trim($data['petani'])))
            ->filter()
            ->take(2)
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->implode('') ?: 'PT';

        return [
            'tiket' => $tiket,
            'jam' => now('Asia/Jakarta')->format('H:i'),
            'inisial' => $inisial,
            'petani' => $data['petani'],
            'kebun' => $data['kebun'],
            'netto_awal' => $nettoAwal,
            'grade' => $data['grade'],
            'sortasi_persen' => $sortasi,
            'netto_akhir' => $nettoAkhir,
            'status' => 'selesai',
        ];
    }

    private function syncToPembayaran(array $gradingItem): void
    {
        $payments = session()->get('operator_pembayaran_tbs', []);
        $brutoRp = (int) round($gradingItem['netto_akhir'] * self::HARGA_PER_KG);
        $found = false;

        foreach ($payments as &$p) {
            if ($p['tiket'] === $gradingItem['tiket']) {
                $p['netto_akhir'] = $gradingItem['netto_akhir'];
                $p['grade'] = $gradingItem['grade'];
                $p['bruto_rp'] = $brutoRp;
                $potongan = min((int) $p['potongan_pinjaman'], $brutoRp);
                $p['potongan_pinjaman'] = $potongan;
                $p['bersih_rp'] = max(0, $brutoRp - $potongan);
                $found = true;
                break;
            }
        }
        unset($p);

        if (! $found) {
            array_unshift($payments, [
                'tiket' => $gradingItem['tiket'],
                'jam' => $gradingItem['jam'],
                'inisial' => $gradingItem['inisial'],
                'petani' => $gradingItem['petani'],
                'kebun' => $gradingItem['kebun'],
                'grade' => $gradingItem['grade'],
                'netto_akhir' => $gradingItem['netto_akhir'],
                'bruto_rp' => $brutoRp,
                'potongan_pinjaman' => 0,
                'bersih_rp' => $brutoRp,
                'metode' => 'tunai',
                'status' => 'belum_dibayar',
            ]);
        }

        session()->put('operator_pembayaran_tbs', $payments);
    }
}
<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanHarianController extends Controller
{
    public function index()
    {
        $summary = $this->buildSummary();

        return view('operator.laporan-harian', $summary);
    }

    public function exportCsv(): StreamedResponse
    {
        $summary = $this->buildSummary();
        $filename = 'laporan-harian-operator-' . now('Asia/Jakarta')->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($summary) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tiket', 'Petani', 'Kebun', 'Netto Akhir (kg)', 'Nilai Kotor (Rp)', 'Potongan (Rp)', 'Bersih (Rp)', 'Status']);
            foreach ($summary['rows'] as $r) {
                fputcsv($out, [
                    $r['tiket'],
                    $r['petani'],
                    $r['kebun'],
                    $r['netto_akhir'],
                    $r['bruto_rp'],
                    $r['potongan_pinjaman'],
                    $r['bersih_rp'],
                    $r['status'],
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildSummary(): array
    {
        $payments = session()->get('operator_pembayaran_tbs', [
            [
                'tiket' => 'TKT-01',
                'petani' => 'H. Darwis',
                'kebun' => 'Blok A',
                'netto_akhir' => 1970,
                'bruto_rp' => 4925000,
                'potongan_pinjaman' => 500000,
                'bersih_rp' => 4425000,
                'status' => 'lunas',
            ],
            [
                'tiket' => 'TKT-02',
                'petani' => 'Siti Aminah',
                'kebun' => 'Blok B',
                'netto_akhir' => 1164,
                'bruto_rp' => 2910000,
                'potongan_pinjaman' => 600000,
                'bersih_rp' => 2310000,
                'status' => 'belum_dibayar',
            ],
        ]);

        $loans = session()->get('operator_pencairan_pinjaman', []);
        $installments = session()->get('operator_cicilan_manual', []);

        $totalNetto = array_sum(array_map(fn ($r) => (int) ($r['netto_akhir'] ?? 0), $payments));
        $totalBruto = array_sum(array_map(fn ($r) => (int) ($r['bruto_rp'] ?? 0), $payments));
        $totalPotongan = array_sum(array_map(fn ($r) => (int) ($r['potongan_pinjaman'] ?? 0), $payments));
        $totalCairPinjaman = array_sum(array_map(
            fn ($l) => ($l['status'] ?? '') === 'dicairkan' ? (int) ($l['nominal_cair'] ?? 0) : 0,
            $loans
        ));
        $totalCicilan = array_sum(array_map(fn ($c) => (int) ($c['nominal'] ?? 0), $installments));

        return [
            'rows' => $payments,
            'totalNetto' => $totalNetto,
            'totalBruto' => $totalBruto,
            'totalPotongan' => $totalPotongan,
            'totalCairPinjaman' => $totalCairPinjaman,
            'totalCicilan' => $totalCicilan,
            'tanggalLaporan' => now('Asia/Jakarta')->translatedFormat('d M Y'),
        ];
    }
}
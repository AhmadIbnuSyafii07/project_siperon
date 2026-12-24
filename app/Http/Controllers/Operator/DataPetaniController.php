<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataPetaniController extends Controller
{
    public function index()
    {
        $farmers = session()->get('operator_data_petani', [
            [
                'kode' => 'PTN-01',
                'inisial' => 'HD',
                'nama' => 'H. Darwis',
                'telepon' => '0812-7001-1101',
                'kebun' => 'Blok A',
                'luas_ha' => 4.5,
                'sisa_pinjaman' => 3500000,
                'status' => 'aktif',
            ],
            [
                'kode' => 'PTN-02',
                'inisial' => 'SA',
                'nama' => 'Siti Aminah',
                'telepon' => '0813-7002-2202',
                'kebun' => 'Blok B',
                'luas_ha' => 2.8,
                'sisa_pinjaman' => 3000000,
                'status' => 'aktif',
            ],
            [
                'kode' => 'PTN-03',
                'inisial' => 'JP',
                'nama' => 'Joko Pranowo',
                'telepon' => '0852-7003-3303',
                'kebun' => 'Blok C',
                'luas_ha' => 3.2,
                'sisa_pinjaman' => 5000000,
                'status' => 'aktif',
            ],
            [
                'kode' => 'PTN-04',
                'inisial' => 'L',
                'nama' => 'Lestari',
                'telepon' => '0821-7004-4404',
                'kebun' => 'Blok A',
                'luas_ha' => 1.9,
                'sisa_pinjaman' => 0,
                'status' => 'aktif',
            ],
        ]);

        return view('operator.data-petani', compact('farmers'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePayload($request);
        $farmers = session()->get('operator_data_petani', []);
        $kode = 'PTN-0' . (count($farmers) + 1);
        $record = $this->buildRecord($data, $kode, 0);

        array_unshift($farmers, $record);
        session()->put('operator_data_petani', $farmers);

        return response()->json(['ok' => true, 'item' => $record], 201);
    }

    public function update(Request $request, string $kode)
    {
        $data = $this->validatePayload($request);
        $farmers = session()->get('operator_data_petani', []);
        $updated = null;

        foreach ($farmers as &$farmer) {
            if ($farmer['kode'] === $kode) {
                $farmer = $this->buildRecord($data, $kode, (int) ($farmer['sisa_pinjaman'] ?? 0));
                $updated = $farmer;
                break;
            }
        }
        unset($farmer);

        session()->put('operator_data_petani', $farmers);

        return response()->json(['ok' => true, 'item' => $updated]);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:120',
            'telepon' => 'required|string|max:30',
            'kebun' => 'required|string|max:80',
            'luas_ha' => 'required|numeric|min:0.1|max:500',
            'status' => 'required|in:aktif,nonaktif',
        ]);
    }

    private function buildRecord(array $data, string $kode, int $sisaPinjaman): array
    {
        $inisial = collect(preg_split('/\s+/', trim($data['nama'])))
            ->filter()
            ->take(2)
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->implode('') ?: 'PT';

        return [
            'kode' => $kode,
            'inisial' => $inisial,
            'nama' => $data['nama'],
            'telepon' => $data['telepon'],
            'kebun' => $data['kebun'],
            'luas_ha' => round((float) $data['luas_ha'], 1),
            'sisa_pinjaman' => $sisaPinjaman,
            'status' => $data['status'],
        ];
    }
}
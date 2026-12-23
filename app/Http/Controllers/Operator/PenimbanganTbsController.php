<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PenimbanganTbsController extends Controller
{
    public function index()
    {
        $items = session()->get('operator_penimbangan_tbs', [
            [
                'tiket' => 'TKT-01',
                'jam' => '07:20',
                'inisial' => 'HD',
                'petani' => 'H. Darwis',
                'kebun' => 'Blok A',
                'bruto' => 3200,
                'tara' => 1200,
                'netto' => 2000,
                'can_edit' => false,
                'can_delete' => false,
            ],
            [
                'tiket' => 'TKT-02',
                'jam' => '08:05',
                'inisial' => 'SA',
                'petani' => 'Siti Aminah',
                'kebun' => 'Blok B',
                'bruto' => 1850,
                'tara' => 650,
                'netto' => 1200,
                'can_edit' => true,
                'can_delete' => true,
            ],
        ]);

        $petaniOptions = [
            ['nama' => 'H. Darwis', 'kebun' => 'Blok A'],
            ['nama' => 'Siti Aminah', 'kebun' => 'Blok B'],
            ['nama' => 'Joko Pranowo', 'kebun' => 'Blok C'],
            ['nama' => 'Lestari', 'kebun' => 'Blok D'],
        ];

        return view('operator.penimbangan-tbs', compact('items', 'petaniOptions'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePayload($request);
        $items = session()->get('operator_penimbangan_tbs', []);
        $record = $this->buildRecord($data, 'TKT-0' . (count($items) + 1));
        array_unshift($items, $record);
        session()->put('operator_penimbangan_tbs', $items);

        return response()->json(['ok' => true, 'item' => $record], 201);
    }

    public function update(Request $request, string $tiket)
    {
        $data = $this->validatePayload($request);
        $items = session()->get('operator_penimbangan_tbs', []);
        $updated = null;

        foreach ($items as &$item) {
            if ($item['tiket'] === $tiket) {
                $item = array_merge($item, $this->buildRecord($data, $tiket));
                $updated = $item;
                break;
            }
        }
        unset($item);

        session()->put('operator_penimbangan_tbs', $items);

        return response()->json(['ok' => true, 'item' => $updated]);
    }

    public function destroy(string $tiket)
    {
        $items = array_values(array_filter(
            session()->get('operator_penimbangan_tbs', []),
            fn ($item) => $item['tiket'] !== $tiket
        ));
        session()->put('operator_penimbangan_tbs', $items);

        return response()->json(['ok' => true, 'tiket' => $tiket]);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'petani' => 'required|string|max:120',
            'kebun' => 'required|string|max:80',
            'bruto' => 'required|numeric|min:0',
            'tara' => 'required|numeric|min:0',
        ]);
    }

    private function buildRecord(array $data, string $tiket): array
    {
        $bruto = (int) round((float) $data['bruto']);
        $tara = (int) round((float) $data['tara']);
        $netto = max(0, $bruto - $tara);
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
            'bruto' => $bruto,
            'tara' => $tara,
            'netto' => $netto,
            'can_edit' => true,
            'can_delete' => true,
        ];
    }
}
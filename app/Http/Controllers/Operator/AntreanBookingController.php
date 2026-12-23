<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AntreanBookingController extends Controller
{
    public function index()
    {
        $bookings = session()->get('operator_antrean_booking', [
            [
                'tiket' => 'TKT-01',
                'jam' => '07:20',
                'inisial' => 'HD',
                'petani' => 'H. Darwis',
                'kebun' => 'Blok A (4,5 ha)',
                'tonase' => '2.000 kg',
                'status' => 'selesai',
                'badge' => 'Selesai',
                'catatan' => 'Timbang rampung, siap cetak nota.',
            ],
            [
                'tiket' => 'TKT-02',
                'jam' => '08:05',
                'inisial' => 'SA',
                'petani' => 'Siti Aminah',
                'kebun' => 'Blok B (2,8 ha)',
                'tonase' => '1.200 kg',
                'status' => 'diproses',
                'badge' => 'Diproses',
                'catatan' => 'Sedang masuk antrean sortasi.',
            ],
            [
                'tiket' => 'TKT-03',
                'jam' => '09:00',
                'inisial' => 'JP',
                'petani' => 'Joko Pranowo',
                'kebun' => 'Blok C (3,2 ha)',
                'tonase' => 'Estimasi 1.500 kg',
                'status' => 'menunggu',
                'badge' => 'Menunggu',
                'catatan' => 'Menunggu kedatangan armada.',
            ],
            [
                'tiket' => 'TKT-04',
                'jam' => '09:30',
                'inisial' => 'L',
                'petani' => 'Lestari',
                'kebun' => 'Blok A (1,9 ha)',
                'tonase' => 'Estimasi 900 kg',
                'status' => 'menunggu',
                'badge' => 'Menunggu',
                'catatan' => 'Booking shift pagi terkonfirmasi.',
            ],
        ]);

        return view('operator.antrean-booking', compact('bookings'));
    }

    public function updateStatus(Request $request, string $tiket)
    {
        $validated = $request->validate([
            'status' => 'required|in:terjadwal,datang,selesai,batal',
        ]);

        $bookings = session()->get('operator_antrean_booking', []);
        $map = [
            'terjadwal' => 'menunggu',
            'datang' => 'diproses',
            'selesai' => 'selesai',
            'batal' => 'batal',
        ];
        $labels = [
            'terjadwal' => 'Terjadwal',
            'datang' => 'Datang',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
        ];

        foreach ($bookings as &$item) {
            if ($item['tiket'] === $tiket) {
                $item['status'] = $map[$validated['status']];
                $item['badge'] = $labels[$validated['status']];
                $item['status_booking'] = $validated['status'];
            }
        }
        unset($item);

        session()->put('operator_antrean_booking', $bookings);

        return response()->json([
            'ok' => true,
            'tiket' => $tiket,
            'status_booking' => $validated['status'],
            'status_ui' => $map[$validated['status']],
            'badge' => $labels[$validated['status']],
        ]);
    }
}
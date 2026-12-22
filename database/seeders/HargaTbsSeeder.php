<?php

namespace Database\Seeders;

use App\Models\HargaTbs;
use App\Models\User;
use Illuminate\Database\Seeder;

class HargaTbsSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id') ?? 1;

        $prices = [
            2650, 2680, 2700, 2670, 2720, 2750, 2740, 2790,
            2820, 2800, 2850, 2880, 2860, 2900, 2920, 2890,
            2840, 2810, 2800, 2900, 2800, 2850, 3000, 2980,
        ];

        $startDate = now()->subDays(23)->startOfDay();

        foreach ($prices as $idx => $harga) {
            $tanggal = $startDate->copy()->addDays($idx)->toDateString();

            HargaTbs::updateOrCreate(
                ['tanggal' => $tanggal],
                [
                    'harga_per_kg' => $harga,
                    'catatan' => $idx === count($prices) - 1 ? 'Ikut harga pabrik' : null,
                    'dibuat_oleh' => $adminId,
                    'diubah_oleh' => $adminId,
                ]
            );
        }
    }
}
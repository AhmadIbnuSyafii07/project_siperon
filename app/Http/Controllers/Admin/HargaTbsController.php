<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHargaTbsRequest;
use App\Http\Requests\Admin\UpdateHargaTbsRequest;
use App\Models\HargaTbs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HargaTbsController extends Controller
{
    public function index(): View
    {
        $allDesc = HargaTbs::with(['creator', 'updater'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $hargaAktif = $allDesc->first();

        for ($i = 0; $i < $allDesc->count(); $i++) {
            $current = $allDesc[$i];
            $prev = $allDesc[$i + 1] ?? null;

            if ($prev) {
                $current->harga_sebelumnya = (int) $prev->harga_per_kg;
                $current->perubahan_nominal = (int) ($current->harga_per_kg - $prev->harga_per_kg);
                $current->perubahan_persen = $prev->harga_per_kg > 0
                    ? ($current->perubahan_nominal / $prev->harga_per_kg) * 100
                    : 0.0;
            }
        }

        $page = max(1, (int) request('page', 1));
        $perPage = 5;
        $hargaList = new LengthAwarePaginator(
            $allDesc->forPage($page, $perPage)->values(),
            $allDesc->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $last30 = $allDesc->take(30);
        $maxItem = $last30->sortByDesc('harga_per_kg')->first();
        $minItem = $last30->sortBy('harga_per_kg')->first();

        $currentMonthAvg = (float) ($allDesc->filter(fn ($r) => $r->tanggal->isCurrentMonth())->avg('harga_per_kg') ?? 0);
        $prevMonthAvg = (float) ($allDesc->filter(fn ($r) => $r->tanggal->isSameMonth(now()->subMonth()))->avg('harga_per_kg') ?? 0);
        $momPct = $prevMonthAvg > 0 ? (($currentMonthAvg - $prevMonthAvg) / $prevMonthAvg) * 100 : 0.0;

        $stats = [
            'rata_rata' => (int) round($last30->avg('harga_per_kg') ?? 0),
            'tertinggi' => (int) ($maxItem?->harga_per_kg ?? 0),
            'tanggal_tertinggi' => $maxItem?->tanggal?->translatedFormat('d M Y') ?? '-',
            'terendah' => (int) ($minItem?->harga_per_kg ?? 0),
            'tanggal_terendah' => $minItem?->tanggal?->translatedFormat('d M Y') ?? '-',
            'persen_bulan_lalu' => $momPct,
        ];

        $hargaKemarin = $allDesc->skip(1)->first()?->harga_per_kg ?? $hargaAktif?->harga_per_kg ?? 3000;

        $chartPoints = $last30->reverse()->values()->map(fn ($r) => [
            'tanggal_label' => $r->tanggal->translatedFormat('d M'),
            'harga_per_kg' => (int) $r->harga_per_kg,
        ]);

        $aktivitasTerakhir = collect();

        if (Schema::hasTable('log_aktivitas')) {
            $query = DB::table('log_aktivitas')
                ->leftJoin('users', 'users.id', '=', 'log_aktivitas.user_id');

            if (Schema::hasColumn('log_aktivitas', 'modul')) {
                $query->where('log_aktivitas.modul', 'harga_tbs');
            } elseif (Schema::hasColumn('log_aktivitas', 'tabel')) {
                $query->where('log_aktivitas.tabel', 'harga_tbs');
            }

            $aktivitasTerakhir = $query
                ->orderByDesc('log_aktivitas.id')
                ->limit(3)
                ->select('log_aktivitas.*', 'users.name as user_name')
                ->get()
                ->map(function ($row) {
                    $row->user = (object) ['name' => $row->user_name ?? 'Admin'];
                    $row->created_at = $row->created_at ? Carbon::parse($row->created_at) : null;

                    return $row;
                });
        }

        $duplicateHarga = null;
        if (request()->old('tanggal')) {
            $duplicateHarga = HargaTbs::whereDate('tanggal', request()->old('tanggal'))->first();
        }

        return view('admin.harga-tbs.index', compact(
            'hargaList',
            'hargaAktif',
            'hargaKemarin',
            'stats',
            'chartPoints',
            'aktivitasTerakhir',
            'duplicateHarga'
        ));
    }

    public function store(StoreHargaTbsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $record = DB::transaction(function () use ($validated, $request) {
            $item = HargaTbs::create([
                'tanggal' => $validated['tanggal'],
                'harga_per_kg' => $validated['harga_per_kg'],
                'catatan' => $validated['catatan'] ?? null,
                'dibuat_oleh' => $request->user()->id,
                'diubah_oleh' => $request->user()->id,
            ]);

            $this->writeLog(
                userId: $request->user()->id,
                aksi: 'create',
                deskripsi: 'menambah harga ' . Carbon::parse($item->tanggal)->translatedFormat('d M') . ' Rp' . number_format($item->harga_per_kg, 0, ',', '.'),
                dataLama: null,
                dataBaru: $item->toArray(),
                alasan: null
            );

            return $item;
        });

        $label = $record->tanggal->translatedFormat('d M Y');

        return redirect()
            ->route('admin.harga-tbs.index')
            ->with('success', "Harga {$label} berhasil disimpan.")
            ->with('highlighted_id', $record->id);
    }

    public function update(UpdateHargaTbsRequest $request, HargaTbs $hargaTbs): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request, $hargaTbs) {
            $lama = $hargaTbs->toArray();

            $hargaTbs->update([
                'tanggal' => $validated['tanggal'],
                'harga_per_kg' => $validated['harga_per_kg'],
                'catatan' => $validated['catatan'] ?? null,
                'diubah_oleh' => $request->user()->id,
            ]);

            $fresh = $hargaTbs->fresh();

            $this->writeLog(
                userId: $request->user()->id,
                aksi: 'update',
                deskripsi: 'mengubah harga ' . $fresh->tanggal->translatedFormat('d M') . ' jadi Rp' . number_format($fresh->harga_per_kg, 0, ',', '.'),
                dataLama: $lama,
                dataBaru: $fresh->toArray(),
                alasan: $validated['alasan']
            );
        });

        return redirect()
            ->route('admin.harga-tbs.index')
            ->with('success', 'Harga ' . $hargaTbs->tanggal->translatedFormat('d M Y') . ' berhasil diperbarui.')
            ->with('highlighted_id', $hargaTbs->id);
    }

    public function destroy(Request $request, HargaTbs $hargaTbs): RedirectResponse
    {
        $validated = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'alasan.required' => 'Alasan penghapusan wajib diisi.',
            'alasan.min' => 'Alasan penghapusan minimal 5 karakter.',
        ]);

        if ($hargaTbs->status === 'Aktif') {
            return redirect()
                ->route('admin.harga-tbs.index')
                ->with('success', 'Harga aktif tidak bisa dihapus. Tambahkan harga baru terlebih dahulu.');
        }

        DB::transaction(function () use ($hargaTbs, $request, $validated) {
            $lama = $hargaTbs->toArray();
            $tanggalLabel = $hargaTbs->tanggal->translatedFormat('d M');

            $hargaTbs->delete();

            $this->writeLog(
                userId: $request->user()->id,
                aksi: 'delete',
                deskripsi: "menghapus harga {$tanggalLabel}",
                dataLama: $lama,
                dataBaru: null,
                alasan: $validated['alasan']
            );
        });

        return redirect()
            ->route('admin.harga-tbs.index')
            ->with('success', 'Data harga TBS berhasil dihapus.');
    }

    public function export(): StreamedResponse
    {
        $rows = HargaTbs::with('creator')->orderByDesc('tanggal')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'Harga per Kg', 'Catatan', 'Diinput Oleh']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->tanggal->toDateString(),
                    $row->harga_per_kg,
                    $row->catatan ?? '',
                    $row->creator?->name ?? 'Admin',
                ]);
            }
            fclose($out);
        }, 'harga-tbs-' . now()->format('Y-m-d') . '.csv');
    }

    private function writeLog(
        int $userId,
        string $aksi,
        string $deskripsi,
        ?array $dataLama,
        ?array $dataBaru,
        ?string $alasan
    ): void {
        if (! Schema::hasTable('log_aktivitas')) {
            return;
        }

        $payload = [
            'user_id' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('log_aktivitas', 'tabel')) {
            $payload['tabel'] = 'harga_tbs';
        }
        if (Schema::hasColumn('log_aktivitas', 'modul')) {
            $payload['modul'] = 'harga_tbs';
        }
        if (Schema::hasColumn('log_aktivitas', 'aksi')) {
            $payload['aksi'] = $aksi;
        }
        if (Schema::hasColumn('log_aktivitas', 'deskripsi')) {
            $payload['deskripsi'] = $deskripsi;
        }
        if (Schema::hasColumn('log_aktivitas', 'data_lama')) {
            $payload['data_lama'] = $dataLama ? json_encode($dataLama) : null;
        }
        if (Schema::hasColumn('log_aktivitas', 'data_baru')) {
            $payload['data_baru'] = $dataBaru ? json_encode($dataBaru) : null;
        }
        if (Schema::hasColumn('log_aktivitas', 'alasan')) {
            $payload['alasan'] = $alasan;
        }

        DB::table('log_aktivitas')->insert($payload);
    }
}
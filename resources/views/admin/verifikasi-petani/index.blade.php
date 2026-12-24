@extends('layouts.admin')

@section('title', 'Verifikasi Petani')

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/css/modules/verifikasi-petani.css') }}">
@endpush

@section('content')
@php
    $currentStatus = $status ?? '';
    $menungguCount = $counts['menunggu'] ?? 0;
    $aktifCount = $counts['aktif'] ?? 0;
    $ditolakCount = $counts['ditolak'] ?? 0;
    $totalCount = $menungguCount + $aktifCount + $ditolakCount;
    $selectedPetani = $petaniList->first();
@endphp

<div class="ver-page">
    <section class="ver-hero">
        <div>
            <div style="font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;opacity:.85;">
                Kontrol Akses Petani
            </div>
            <h1 class="ver-hero__title">Verifikasi Petani</h1>
            <p class="ver-hero__desc">Setujui atau tolak akun petani yang sudah memverifikasi OTP.</p>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <span class="ver-pill ver-pill--menunggu">Menunggu: {{ $menungguCount }}</span>
            <span class="ver-pill ver-pill--disetujui">Aktif: {{ $aktifCount }}</span>
            <span class="ver-pill ver-pill--ditolak">Ditolak: {{ $ditolakCount }}</span>
        </div>
    </section>

    @if (session('success'))
        <div class="ver-toast-wrap">
            <div class="ver-toast">{{ session('success') }}</div>
        </div>
    @endif

    <div class="ver-grid">
        <section class="ver-card">
            <div class="ver-filters" role="tablist" aria-label="Filter status verifikasi">
                <a href="{{ route('admin.verifikasi-petani.index') }}" class="ver-chip-btn {{ $currentStatus === '' ? 'is-active' : '' }}">
                    Semua ({{ $totalCount }})
                </a>
                <a href="{{ route('admin.verifikasi-petani.index', ['status' => 'menunggu_verifikasi_operator']) }}" class="ver-chip-btn {{ $currentStatus === 'menunggu_verifikasi_operator' ? 'is-active' : '' }}">
                    Menunggu ({{ $menungguCount }})
                </a>
                <a href="{{ route('admin.verifikasi-petani.index', ['status' => 'aktif']) }}" class="ver-chip-btn {{ $currentStatus === 'aktif' ? 'is-active' : '' }}">
                    Aktif ({{ $aktifCount }})
                </a>
                <a href="{{ route('admin.verifikasi-petani.index', ['status' => 'ditolak']) }}" class="ver-chip-btn {{ $currentStatus === 'ditolak' ? 'is-active' : '' }}">
                    Ditolak ({{ $ditolakCount }})
                </a>
            </div>

            <div class="ver-queue">
                @forelse ($petaniList as $petani)
                    @php
                        $pillClass = match ($petani->status) {
                            'aktif' => 'ver-pill--disetujui',
                            'ditolak' => 'ver-pill--ditolak',
                            default => 'ver-pill--menunggu',
                        };
                        $pillLabel = match ($petani->status) {
                            'aktif' => 'Disetujui',
                            'ditolak' => 'Ditolak',
                            default => 'Menunggu',
                        };
                    @endphp

                    <article class="ver-item {{ $loop->first ? 'is-selected' : '' }}">
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <strong>{{ $petani->name }}</strong>
                                <span class="ver-pill {{ $pillClass }}">{{ $pillLabel }}</span>
                                <span class="ver-pill ver-pill--disetujui">
                                    {{ $petani->otp_verified_at ? 'OTP Terverifikasi' : 'Belum OTP' }}
                                </span>
                            </div>
                            <div style="font-size:13px;opacity:.8;margin-top:4px;">
                                WA: {{ $petani->phone ?? '-' }} &middot; {{ $petani->email }}
                            </div>
                            @if ($petani->verification_note)
                                <div style="font-size:12px;opacity:.72;margin-top:4px;">
                                    Catatan: {{ $petani->verification_note }}
                                </div>
                            @endif
                        </div>

                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            @if ($petani->status !== 'aktif')
                                <form method="POST" action="{{ route('admin.verifikasi-petani.approve', $petani) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="ver-btn ver-btn--ok">Setujui</button>
                                </form>
                            @endif

                            @if ($petani->status !== 'ditolak')
                                <form method="POST" action="{{ route('admin.verifikasi-petani.reject', $petani) }}" style="display:inline-flex;gap:6px;align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="text"
                                        name="verification_note"
                                        value="Data kebun/identitas belum sesuai"
                                        aria-label="Alasan penolakan"
                                        style="padding:7px 10px;border-radius:10px;border:1px solid var(--ver-border);background:var(--ver-surface);color:var(--ver-text);font-size:12px;width:190px;"
                                        required
                                    >
                                    <button type="submit" class="ver-btn ver-btn--no">Tolak</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="ver-item">
                        <div style="font-size:13.5px;opacity:.8;">Belum ada data petani pada filter ini.</div>
                    </div>
                @endforelse
            </div>

            @if ($petaniList->hasPages())
                <div style="margin-top:16px;">{{ $petaniList->links() }}</div>
            @endif
        </section>

        <aside class="ver-card">
            <h2 style="margin:0 0 12px;font-size:17px;">Checklist Verifikasi</h2>

            <label class="ver-check">
                <input type="checkbox" {{ $selectedPetani?->otp_verified_at ? 'checked' : '' }} disabled>
                <span>OTP WhatsApp 6 digit terverifikasi</span>
            </label>
            <label class="ver-check">
                <input type="checkbox" disabled>
                <span>Nama &amp; nomor WhatsApp sesuai identitas</span>
            </label>
            <label class="ver-check">
                <input type="checkbox" disabled>
                <span>Lokasi blok &amp; estimasi luas kebun wajar</span>
            </label>

            <div style="margin-top:14px;font-size:12.5px;opacity:.78;line-height:1.6;">
                Setelah disetujui, status akun berubah menjadi <strong>aktif</strong> dan petani bisa masuk ke portal SiPeron.
            </div>
        </aside>
    </div>
</div>
@endsection
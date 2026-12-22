@extends('layouts.admin')

@section('title', 'Verifikasi Petani')

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/css/modules/verifikasi-petani.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('admin/js/modules/verifikasi-petani.js') }}" defer></script>
@endpush

@section('content')
<div class="ver-page" data-verifikasi-app>
    <section class="ver-hero">
        <div>
            <span style="display:inline-flex;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,.16);font-size:11px;font-weight:700;text-transform:uppercase;">Validasi Berkas</span>
            <h1 class="ver-hero__title">Verifikasi Petani</h1>
            <p class="ver-hero__desc">Periksa kelengkapan identitas dan legalitas lahan sebelum petani aktif menyetor TBS.</p>
        </div>
    </section>

    <div class="ver-grid">
        <section class="ver-card">
            <div class="ver-filters">
                <button type="button" class="ver-chip-btn is-active" data-ver-filter="all">Semua</button>
                <button type="button" class="ver-chip-btn" data-ver-filter="menunggu">Menunggu</button>
                <button type="button" class="ver-chip-btn" data-ver-filter="disetujui">Disetujui</button>
                <button type="button" class="ver-chip-btn" data-ver-filter="ditolak">Ditolak</button>
                <input type="search" placeholder="Cari pemohon..." style="margin-left:auto;min-height:34px;padding:0 12px;border-radius:999px;border:1px solid var(--ver-border);background:var(--ver-surface);color:var(--ver-text);" data-ver-search>
            </div>

            <div class="ver-queue" data-ver-queue>
                @foreach ($antrean as $item)
                    <article
                        class="ver-item"
                        data-kode="{{ $item['kode'] }}"
                        data-nama="{{ $item['nama'] }}"
                        data-blok="{{ $item['blok'] }}"
                        data-luas="{{ $item['luas'] }}"
                        data-status="{{ $item['status'] }}"
                    >
                        <div>
                            <strong>{{ $item['nama'] }}</strong>
                            <div style="font-size:12px;color:var(--ver-muted);">{{ $item['kode'] }} · {{ $item['blok'] }} · {{ $item['luas'] }} ha</div>
                            <div style="font-size:12px;margin-top:4px;">Berkas: {{ $item['dokumen'] }}</div>
                            <div data-ver-note hidden style="font-size:12px;color:var(--ver-danger);margin-top:4px;"></div>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <span class="ver-pill ver-pill--{{ $item['status'] }}" data-ver-pill>{{ ucfirst($item['status']) }}</span>
                            <button type="button" class="ver-btn ver-btn--ok" data-ver-row-approve>Setujui</button>
                            <button type="button" class="ver-btn ver-btn--no" data-ver-row-reject>Tolak</button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <aside class="ver-card">
            <h2 style="margin:0 0 4px;font-size:18px;">Panel Pemeriksaan</h2>
            <div id="verPreviewName" style="font-size:15px;font-weight:800;">-</div>
            <div id="verPreviewMeta" style="font-size:12px;color:var(--ver-muted);margin-bottom:14px;">Pilih pengajuan di kiri</div>

            <label class="ver-check"><input type="checkbox" data-ver-check> NIK sesuai KTP &amp; tidak ganda</label>
            <label class="ver-check"><input type="checkbox" data-ver-check> Surat kepemilikan / penggarapan kebun valid</label>
            <label class="ver-check"><input type="checkbox" data-ver-check> Luas blok sesuai survei lapangan</label>

            <div style="display:flex;gap:8px;margin-top:14px;">
                <button type="button" class="ver-btn ver-btn--ok" style="flex:1;" data-ver-approve>Setujui Pengajuan</button>
                <button type="button" class="ver-btn ver-btn--no" style="flex:1;" data-ver-reject>Tolak</button>
            </div>
        </aside>
    </div>

    <div id="verRejectModal" class="ver-modal-backdrop" aria-hidden="true">
        <div class="ver-modal">
            <h2 style="margin:0 0 10px;font-size:19px;">Alasan Penolakan</h2>
            <form id="verRejectForm">
                <textarea name="alasan" rows="3" required placeholder="Contoh: Foto KTP buram atau luas kebun belum sesuai." style="width:100%;padding:10px 12px;border-radius:11px;border:1px solid var(--ver-border);background:var(--ver-surface);color:var(--ver-text);"></textarea>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                    <button type="button" class="ver-btn ver-btn--outline" data-ver-close>Batal</button>
                    <button type="submit" class="ver-btn ver-btn--no">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>

    <div id="verToastWrap" class="ver-toast-wrap" aria-live="polite"></div>
</div>
@endsection
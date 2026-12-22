@extends('layouts.admin')
@section('title', 'Pengumuman')
@push('styles') <link rel="stylesheet" href="{{ asset('admin/css/modules/pengumuman.css') }}"> @endpush
@push('scripts') <script src="{{ asset('admin/js/modules/pengumuman.js') }}" defer></script> @endpush
@section('content')
<div class="png-page" data-pengumuman-app>
    <section class="png-hero">
        <div>
            <h1 style="margin:0 0 4px;font-size:27px;font-weight:800">Pengumuman</h1>
            <p style="margin:0;color:rgba(255,255,255,.86);font-size:14px">Siarkan informasi harga, jadwal operasional, dan sematkan info penting.</p>
        </div>
        <button type="button" class="png-btn png-btn--amber" data-png-open>+ Buat Pengumuman</button>
    </section>
    <section class="png-grid" data-png-grid>
        @foreach ($items as $it)
            <article class="png-card {{ $it['pinned'] ? 'is-pinned' : '' }}" data-pinned="{{ $it['pinned'] }}">
                <div style="display:flex;justify-content:space-between;align-items:center"><span class="png-tag">{{ $it['target'] }}</span><span style="font-size:11px;color:var(--png-muted)">{{ $it['tanggal'] }}</span></div>
                <h3 style="margin:0;font-size:16px">{{ $it['judul'] }}</h3>
                <p style="margin:0;font-size:13px;color:var(--png-muted);line-height:1.6">{{ $it['isi'] }}</p>
                <div style="display:flex;gap:8px;margin-top:auto">
                    <button type="button" class="png-btn" data-png-pin>{{ $it['pinned'] ? 'Lepas Semat' : 'Sematkan' }}</button>
                    <button type="button" class="png-btn" data-png-del>Hapus</button>
                </div>
            </article>
        @endforeach
    </section>
    <div id="pngModal" class="png-backdrop" aria-hidden="true">
        <div class="png-modal">
            <h2 style="margin:0 0 12px;font-size:19px">Buat Pengumuman</h2>
            <form id="pngForm" style="display:flex;flex-direction:column;gap:10px">
                <input name="judul" class="png-input" placeholder="Judul pengumuman" required>
                <input name="target" class="png-input" placeholder="Target (mis. Petani & Operator)" required>
                <textarea name="isi" rows="4" class="png-textarea" placeholder="Isi pengumuman..." required></textarea>
                <div style="display:flex;justify-content:flex-end;gap:8px">
                    <button type="button" class="png-btn" data-png-close>Batal</button>
                    <button type="submit" class="png-btn png-btn--amber">Publikasikan</button>
                </div>
            </form>
        </div>
    </div>
    <div id="pngToastWrap" class="png-toast-wrap" aria-live="polite"></div>
</div>
@endsection
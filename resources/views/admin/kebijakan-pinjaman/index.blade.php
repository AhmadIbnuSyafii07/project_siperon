@extends('layouts.admin')

@section('title', 'Kebijakan Pinjaman')

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/css/modules/kebijakan-pinjaman.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('admin/js/modules/kebijakan-pinjaman.js') }}" defer></script>
@endpush

@section('content')
<div class="kbj-page" data-kebijakan-app>
    <section class="kbj-hero">
        <span style="display:inline-flex;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,.16);font-size:11px;font-weight:700;text-transform:uppercase;">Aturan Kredit Peron</span>
        <h1 class="kbj-hero__title">Kebijakan Pinjaman</h1>
        <p class="kbj-hero__desc">Atur bunga flat, plafon maksimal, tenor, batas potongan panen, dan simulasi cicilan petani.</p>
    </section>

    <div class="kbj-grid">
        <section class="kbj-card">
            <h2 style="margin:0 0 14px;font-size:18px;">Parameter Kebijakan</h2>
            <form id="kbjForm">
                <div class="kbj-fields">
                    <div class="kbj-field">
                        <label for="bungaFlat">Bunga Flat (%/bulan)</label>
                        <input id="bungaFlat" name="bunga_flat" type="number" step="0.1" min="0" class="kbj-input" value="{{ $kebijakan['bunga_flat'] }}" required>
                    </div>
                    <div class="kbj-field">
                        <label for="plafonMaks">Plafon Maksimal (Rp)</label>
                        <input id="plafonMaks" name="plafon_maks" type="number" step="500000" min="500000" class="kbj-input" value="{{ $kebijakan['plafon_maks'] }}" required>
                    </div>
                    <div class="kbj-field">
                        <label for="tenorMaks">Tenor Maksimal (bulan)</label>
                        <input id="tenorMaks" name="tenor_maks" type="number" min="1" max="36" class="kbj-input" value="{{ $kebijakan['tenor_maks'] }}" required>
                    </div>
                    <div class="kbj-field">
                        <label for="potonganMaks">Potongan per Panen (%)</label>
                        <input id="potonganMaks" name="potongan_maks" type="number" min="1" max="100" class="kbj-input" value="{{ $kebijakan['potongan_maks'] }}" required>
                    </div>
                    <div class="kbj-field">
                        <label for="dendaPersen">Denda Keterlambatan (%)</label>
                        <input id="dendaPersen" name="denda_persen" type="number" step="0.1" min="0" class="kbj-input" value="{{ $kebijakan['denda_persen'] }}" required>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
                    <button type="button" class="kbj-btn kbj-btn--outline" data-kbj-reset>Reset</button>
                    <button type="submit" class="kbj-btn kbj-btn--primary">Simpan Kebijakan</button>
                </div>
            </form>
        </section>

        <aside class="kbj-card">
            <h2 style="margin:0 0 12px;font-size:18px;">Simulasi Otomatis</h2>
            <div class="kbj-sim-box">
                <div class="kbj-sim-row"><span>Pokok Acuan</span><strong id="kbjSimPokok">-</strong></div>
                <div class="kbj-sim-row"><span>Tenor Maksimal</span><strong id="kbjSimTenor">-</strong></div>
                <div class="kbj-sim-row"><span>Estimasi Bunga</span><strong id="kbjSimBunga">-</strong></div>
                <div class="kbj-sim-row"><span>Total &amp; Cicilan</span><strong id="kbjSimTotal">-</strong></div>
                <div class="kbj-sim-row"><span>Batas Potongan</span><strong id="kbjSimPotongan">-</strong></div>
            </div>
        </aside>
    </div>

    <div id="kbjToastWrap" class="kbj-toast-wrap" aria-live="polite"></div>
</div>
@endsection
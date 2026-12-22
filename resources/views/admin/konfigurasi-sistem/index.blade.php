@extends('layouts.admin')
@section('title', 'Konfigurasi Sistem')
@push('styles') <link rel="stylesheet" href="{{ asset('admin/css/modules/konfigurasi-sistem.css') }}"> @endpush
@push('scripts') <script src="{{ asset('admin/js/modules/konfigurasi-sistem.js') }}" defer></script> @endpush
@section('content')
<div class="cfg-page" data-config-app>
    <section class="cfg-hero">
        <h1 style="margin:0 0 4px;font-size:27px;font-weight:800">Konfigurasi Sistem</h1>
        <p style="margin:0;color:rgba(255,255,255,.86);font-size:14px">Atur identitas peron, aturan potongan otomatis, dan pratinjau JSON konfigurasi.</p>
    </section>
    <div class="cfg-grid">
        <form id="cfgForm" class="cfg-card">
            <div class="cfg-row">
                <label for="namaPeron"><strong>Nama Peron</strong></label>
                <input id="namaPeron" name="nama_peron" value="{{ $config['nama_peron'] }}" style="padding:8px 12px;border-radius:10px;border:1px solid var(--cfg-border);background:var(--cfg-surface);color:var(--cfg-text)">
            </div>
            <div class="cfg-row">
                <label for="zonaWaktu"><strong>Zona Waktu</strong></label>
                <select id="zonaWaktu" name="zona_waktu" style="padding:8px 12px;border-radius:10px;border:1px solid var(--cfg-border);background:var(--cfg-surface);color:var(--cfg-text)">
                    <option value="Asia/Jakarta" @selected($config['zona_waktu']==='Asia/Jakarta')>WIB (Asia/Jakarta)</option>
                    <option value="Asia/Makassar" @selected($config['zona_waktu']==='Asia/Makassar')>WITA (Asia/Makassar)</option>
                </select>
            </div>
            <div class="cfg-row">
                <label for="autoPotong"><strong>Potong Piutang Otomatis saat Panen</strong></label>
                <input id="autoPotong" name="auto_potong" type="checkbox" @checked($config['auto_potong'])>
            </div>
            <div class="cfg-row" style="border-bottom:none">
                <label for="maintenance"><strong>Mode Maintenance Portal</strong></label>
                <input id="maintenance" name="maintenance" type="checkbox" @checked($config['maintenance'])>
            </div>
            <div style="display:flex;justify-content:flex-end;margin-top:14px">
                <button type="submit" class="cfg-btn">Simpan Konfigurasi</button>
            </div>
        </form>
        <aside class="cfg-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                <strong>Pratinjau JSON</strong>
                <button type="button" class="cfg-btn" style="min-height:30px;font-size:12px" data-cfg-copy>Salin</button>
            </div>
            <pre id="cfgJsonPreview" class="cfg-pre"></pre>
        </aside>
    </div>
    <div id="cfgToastWrap" class="cfg-toast-wrap" aria-live="polite"></div>
</div>
@endsection
@extends('layouts.admin')
@section('title', 'Log Aktivitas')
@push('styles') <link rel="stylesheet" href="{{ asset('admin/css/modules/log-aktivitas.css') }}"> @endpush
@push('scripts') <script src="{{ asset('admin/js/modules/log-aktivitas.js') }}" defer></script> @endpush
@section('content')
<div class="log-page" data-log-app>
    <section class="log-hero">
        <div>
            <h1 style="margin:0 0 4px;font-size:27px;font-weight:800">Log Aktivitas</h1>
            <p style="margin:0;color:rgba(255,255,255,.86);font-size:14px">Jejak audit perubahan harga, transaksi timbangan, dan keamanan sistem.</p>
        </div>
        <button type="button" class="log-btn" data-log-export>Ekspor CSV</button>
    </section>
    <section class="log-card">
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
            <input type="search" class="log-btn" style="flex:1;min-width:220px;text-align:left;cursor:text" placeholder="Cari aktor atau aktivitas..." data-log-search>
            <select class="log-btn" data-log-level>
                <option value="all">Semua Level</option>
                <option value="audit">Audit</option>
                <option value="info">Info</option>
                <option value="peringatan">Peringatan</option>
            </select>
        </div>
        <div class="log-timeline">
            @foreach ($logs as $lg)
                <div class="log-item" data-waktu="{{ $lg['waktu'] }}" data-aktor="{{ $lg['aktor'] }}" data-level="{{ $lg['level'] }}" data-aksi="{{ $lg['aksi'] }}">
                    <div style="display:flex;justify-content:space-between;gap:8px;font-size:12px;color:var(--log-muted)">
                        <strong>{{ $lg['aktor'] }}</strong><span>{{ $lg['waktu'] }}</span>
                    </div>
                    <div style="margin-top:5px;font-size:14px;font-weight:600">{{ $lg['aksi'] }}</div>
                </div>
            @endforeach
        </div>
    </section>
    <div id="logToastWrap" class="log-toast-wrap" aria-live="polite"></div>
</div>
@endsection
@extends('layouts.admin')
@section('title', 'Akun Operator')
@push('styles') <link rel="stylesheet" href="{{ asset('admin/css/modules/operator.css') }}"> @endpush
@push('scripts') <script src="{{ asset('admin/js/modules/operator.js') }}" defer></script> @endpush
@section('content')
<div class="opr-page" data-operator-app>
    <section class="opr-hero">
        <div>
            <h1 class="opr-hero__title">Akun Operator</h1>
            <p class="opr-hero__desc">Kelola petugas timbangan, shift kerja, dan akses operasional peron.</p>
        </div>
        <button type="button" class="opr-btn opr-btn--primary" data-opr-add>+ Tambah Operator</button>
    </section>
    <section class="opr-kpis">
        <div class="opr-kpi"><div style="font-size:12px;color:var(--opr-muted);font-weight:700">Total Operator</div><div id="oprKpiTotal" class="opr-kpi__val">0</div></div>
        <div class="opr-kpi"><div style="font-size:12px;color:var(--opr-muted);font-weight:700">Aktif Bertugas</div><div id="oprKpiAktif" class="opr-kpi__val">0</div></div>
        <div class="opr-kpi"><div style="font-size:12px;color:var(--opr-muted);font-weight:700">Cakupan Shift</div><div class="opr-kpi__val">3 Shift</div></div>
    </section>
    <section class="opr-card">
        <div class="opr-toolbar">
            <input type="search" class="opr-input" placeholder="Cari nama atau email..." data-opr-search>
            <select class="opr-select" data-opr-shift>
                <option value="all">Semua Shift</option>
                <option value="Pagi">Shift Pagi</option>
                <option value="Siang">Shift Siang</option>
                <option value="Malam">Shift Malam</option>
            </select>
            <button type="button" class="opr-btn" data-opr-reset>Reset</button>
        </div>
        <div class="opr-table-wrap">
            <table class="opr-table">
                <thead><tr><th>Operator</th><th>Shift</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody data-opr-tbody>
                    @foreach ($operators as $op)
                        <tr data-row data-nama="{{ $op['nama'] }}" data-email="{{ $op['email'] }}" data-shift="{{ $op['shift'] }}" data-status="{{ $op['status'] }}">
                            <td><strong>{{ $op['nama'] }}</strong><div style="font-size:11px;color:var(--opr-muted)">{{ $op['email'] }}</div></td>
                            <td>Shift {{ $op['shift'] }}</td>
                            <td><span class="opr-badge opr-badge--{{ $op['status'] }}">{{ ucfirst($op['status']) }}</span></td>
                            <td style="display:flex;gap:6px;flex-wrap:wrap">
                                <button type="button" class="opr-btn" data-opr-edit>Edit</button>
                                <button type="button" class="opr-btn" data-opr-toggle>{{ $op['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p data-opr-empty hidden style="margin:12px 0 0;color:var(--opr-muted)">Tidak ada operator yang cocok.</p>
    </section>
    <div id="oprModal" class="opr-backdrop" aria-hidden="true">
        <div class="opr-modal">
            <h2 style="margin:0 0 12px;font-size:19px">Form Operator</h2>
            <form id="oprForm">
                <div class="opr-field"><label>Nama</label><input name="nama" class="opr-input" style="width:100%" required></div>
                <div class="opr-field"><label>Email</label><input name="email" type="email" class="opr-input" style="width:100%" required></div>
                <div class="opr-field"><label>Shift</label><select name="shift" class="opr-select" style="width:100%"><option value="Pagi">Pagi</option><option value="Siang">Siang</option><option value="Malam">Malam</option></select></div>
                <div class="opr-field"><label>Status</label><select name="status" class="opr-select" style="width:100%"><option value="aktif">aktif</option><option value="nonaktif">nonaktif</option></select></div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px">
                    <button type="button" class="opr-btn" data-opr-close>Batal</button>
                    <button type="submit" class="opr-btn opr-btn--primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <div id="oprToastWrap" class="opr-toast-wrap" aria-live="polite"></div>
</div>
@endsection
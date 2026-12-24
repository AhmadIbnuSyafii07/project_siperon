@extends('layouts.operator')

@section('title', 'Riwayat Transaksi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/petani-riwayat-laporan.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('operator/js/modules/riwayat-transaksi.js') }}" defer></script>
@endpush

@section('content')
<div class="pr-wrap" data-riwayat-transaksi>
    <div class="pr-head">
        <div>
            <h1>Riwayat transaksi</h1>
            <p>Gabungan log pembayaran TBS, pencairan pinjaman, dan cicilan manual</p>
        </div>
    </div>

    <section class="pr-card">
        <div class="pr-toolbar">
            <h2>Log transaksi operator</h2>
            <div class="pr-tools">
                <input type="search" id="rtSearch" placeholder="Cari petani / kode...">
                <select id="rtJenisFilter" class="pr-select" aria-label="Filter jenis transaksi">
                    <option value="all">Semua jenis</option>
                    <option value="pembayaran_tbs">Pembayaran TBS</option>
                    <option value="pencairan_pinjaman">Pencairan Pinjaman</option>
                    <option value="cicilan_manual">Cicilan Manual</option>
                </select>
            </div>
        </div>

        <div class="pr-table-wrap">
            <table class="pr-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Petani</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="rtTbody">
                    @foreach ($rows as $r)
                        <tr data-row data-jenis="{{ $r['jenis'] }}">
                            <td><strong>{{ $r['kode'] }}</strong><small>{{ $r['jam'] }}</small></td>
                            <td><span class="pr-avatar">{{ $r['inisial'] }}</span> <b>{{ $r['petani'] }}</b></td>
                            <td>{{ $r['jenis_label'] }}</td>
                            <td><strong>Rp{{ number_format($r['nominal'], 0, ',', '.') }}</strong></td>
                            <td>{{ ucfirst($r['metode']) }}</td>
                            <td>
                                <span class="pr-badge pr-badge--{{ $r['status'] }}">
                                    {{ $r['status_label'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
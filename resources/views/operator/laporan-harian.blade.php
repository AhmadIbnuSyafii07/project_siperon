@extends('layouts.operator')

@section('title', 'Laporan Harian')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/petani-riwayat-laporan.css') }}">
@endpush

@section('content')
<div class="pr-wrap">
    <div class="pr-head">
        <div>
            <h1>Laporan harian</h1>
            <p>Rekapitulasi operasional shift per {{ $tanggalLaporan }}</p>
        </div>
        <div class="pr-tools">
            <a href="{{ route('operator.laporan.export') }}" class="pr-btn-gold">Export CSV</a>
            <button type="button" class="pr-btn-primary" onclick="window.print()">Cetak laporan</button>
        </div>
    </div>

    <section class="pr-kpis">
        <article class="pr-kpi pr-kpi--forest"><span>Total netto TBS</span><strong>{{ number_format($totalNetto, 0, ',', '.') }} kg</strong></article>
        <article class="pr-kpi pr-kpi--gold"><span>Nilai kotor TBS</span><strong>Rp{{ number_format($totalBruto, 0, ',', '.') }}</strong></article>
        <article class="pr-kpi pr-kpi--dark"><span>Potongan pinjaman</span><strong>Rp{{ number_format($totalPotongan, 0, ',', '.') }}</strong></article>
    </section>

    <section class="pr-card">
        <div class="pr-toolbar">
            <h2>Ringkasan kas &amp; pencairan</h2>
        </div>
        <div class="pr-summary-grid">
            <div class="pr-summary-box">
                <span>Pencairan pinjaman terealisasi</span>
                <strong>Rp{{ number_format($totalCairPinjaman, 0, ',', '.') }}</strong>
            </div>
            <div class="pr-summary-box">
                <span>Cicilan manual diterima</span>
                <strong>Rp{{ number_format($totalCicilan, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="pr-table-wrap">
            <table class="pr-table">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Petani</th>
                        <th>Kebun</th>
                        <th>Netto akhir</th>
                        <th>Nilai kotor</th>
                        <th>Potongan</th>
                        <th>Bersih</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $r)
                        <tr>
                            <td><strong>{{ $r['tiket'] }}</strong></td>
                            <td>{{ $r['petani'] }}</td>
                            <td>{{ $r['kebun'] }}</td>
                            <td>{{ number_format($r['netto_akhir'], 0, ',', '.') }} kg</td>
                            <td>Rp{{ number_format($r['bruto_rp'], 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($r['potongan_pinjaman'], 0, ',', '.') }}</td>
                            <td><strong>Rp{{ number_format($r['bersih_rp'], 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="pr-badge pr-badge--{{ $r['status'] === 'lunas' ? 'selesai' : 'menunggu' }}">
                                    {{ $r['status'] === 'lunas' ? 'Lunas' : 'Belum dibayar' }}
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
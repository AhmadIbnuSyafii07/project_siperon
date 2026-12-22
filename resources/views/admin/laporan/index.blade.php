@extends('layouts.admin')

@section('title', 'Laporan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/css/modules/laporan.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('admin/js/modules/laporan.js') }}" defer></script>
@endpush

@section('content')
@php
    $chartDays = $chartDays ?? [
        ['label' => 'Sen', 'pct' => 62, 'peak' => false],
        ['label' => 'Sel', 'pct' => 78, 'peak' => false],
        ['label' => 'Rab', 'pct' => 58, 'peak' => false],
        ['label' => 'Kam', 'pct' => 86, 'peak' => false],
        ['label' => 'Jum', 'pct' => 81, 'peak' => false],
        ['label' => 'Sab', 'pct' => 92, 'peak' => false],
        ['label' => 'Min', 'pct' => 100, 'peak' => true],
    ];

    $tbsRows = $laporanTbs ?? [
        ['kode' => 'TBS-20261221-01', 'tanggal' => '21 Des 2026', 'petani' => 'H. Darwis', 'berat' => '4,8 ton', 'harga' => 'Rp2.500/kg', 'total' => 'Rp12.000.000', 'status' => 'selesai'],
        ['kode' => 'TBS-20261220-04', 'tanggal' => '20 Des 2026', 'petani' => 'Siti Aminah', 'berat' => '3,2 ton', 'harga' => 'Rp2.450/kg', 'total' => 'Rp7.840.000', 'status' => 'selesai'],
        ['kode' => 'TBS-20261219-02', 'tanggal' => '19 Des 2026', 'petani' => 'Joko Pranowo', 'berat' => '2,9 ton', 'harga' => 'Rp2.450/kg', 'total' => 'Rp7.105.000', 'status' => 'pending'],
    ];

    $pinjamanRows = $laporanPinjaman ?? [
        ['kode' => 'PJM-091', 'petani' => 'Siti Aminah', 'pokok' => 'Rp3.000.000', 'potongan' => 'Rp900.000', 'sisa' => 'Rp2.100.000', 'status' => 'aktif'],
        ['kode' => 'PJM-088', 'petani' => 'Joko Pranowo', 'pokok' => 'Rp5.000.000', 'potongan' => 'Rp1.500.000', 'sisa' => 'Rp3.500.000', 'status' => 'aktif'],
        ['kode' => 'PJM-074', 'petani' => 'Lestari', 'pokok' => 'Rp2.000.000', 'potongan' => 'Rp2.000.000', 'sisa' => 'Rp0', 'status' => 'lunas'],
    ];
@endphp

<div class="lap-page" data-laporan-page>
    <section class="lap-hero lap-stagger">
        <div class="lap-hero__content">
            <span class="lap-hero__kicker">Rekap &amp; Audit Peron</span>
            <h1 class="lap-hero__title">Laporan Operasional SiPeron</h1>
            <p class="lap-hero__desc">Rekap pembelian TBS, pemotongan pinjaman panen, serta ekspor data harian atau bulanan.</p>
        </div>
        <div class="lap-hero__actions">
            <button type="button" class="lap-btn lap-btn--gold" data-lap-export-csv>Ekspor CSV</button>
            <button type="button" class="lap-btn lap-btn--primary" data-lap-print>Cetak / PDF</button>
        </div>
    </section>

    <section class="lap-stats-grid lap-stagger" aria-label="Ringkasan laporan">
        <article class="lap-stat-card">
            <div class="lap-stat-card__label">Pembelian TBS Bulan Ini</div>
            <div class="lap-stat-card__value">{{ $ringkasan['volume'] ?? '48,2 ton' }}</div>
            <span class="lap-stat-card__meta">+8% dari bulan lalu</span>
        </article>
        <article class="lap-stat-card">
            <div class="lap-stat-card__label">Nilai Pembelian Bruto</div>
            <div class="lap-stat-card__value">{{ $ringkasan['bruto'] ?? 'Rp120,5 jt' }}</div>
            <span class="lap-stat-card__meta">Rata-rata Rp2.500/kg</span>
        </article>
        <article class="lap-stat-card">
            <div class="lap-stat-card__label">Potongan Pinjaman Panen</div>
            <div class="lap-stat-card__value">{{ $ringkasan['potongan'] ?? 'Rp24,8 jt' }}</div>
            <span class="lap-stat-card__meta">Maks 30% per panen</span>
        </article>
        <article class="lap-stat-card">
            <div class="lap-stat-card__label">Total Piutang Aktif</div>
            <div class="lap-stat-card__value">{{ $ringkasan['piutang'] ?? 'Rp186 jt' }}</div>
            <span class="lap-stat-card__meta">24 pinjaman berjalan</span>
        </article>
    </section>

    <section class="lap-card lap-filter-card lap-stagger">
        <form method="GET" action="{{ url()->current() }}" class="lap-filter-grid">
            <div class="lap-field">
                <label for="lapFrom">Dari Tanggal</label>
                <input id="lapFrom" name="from" type="date" class="lap-input" value="{{ request('from', '2026-12-01') }}">
            </div>
            <div class="lap-field">
                <label for="lapTo">Sampai Tanggal</label>
                <input id="lapTo" name="to" type="date" class="lap-input" value="{{ request('to', '2026-12-23') }}">
            </div>
            <div class="lap-field">
                <label for="lapSearch">Cari Petani / Kode</label>
                <input id="lapSearch" type="search" class="lap-input" placeholder="Contoh: Siti, TBS-2026" data-lap-search>
            </div>
            <div class="lap-field">
                <label for="lapStatus">Status</label>
                <select id="lapStatus" class="lap-select" data-lap-status>
                    <option value="all">Semua Status</option>
                    <option value="selesai">Selesai</option>
                    <option value="aktif">Aktif</option>
                    <option value="lunas">Lunas</option>
                    <option value="pending">Pending</option>
                </select>
            </div>
            <div class="lap-field" style="display:flex;gap:8px;">
                <button type="submit" class="lap-btn lap-btn--primary">Terapkan</button>
                <button type="button" class="lap-btn lap-btn--outline" data-lap-reset>Reset</button>
            </div>
        </form>
    </section>

    <section class="lap-mid-grid lap-stagger">
        <article class="lap-card">
            <div class="lap-card__header">
                <h2 class="lap-card__title">Tren Pembelian TBS 7 Hari</h2>
                <span class="lap-chip lap-chip--info">Satuan: Tonase</span>
            </div>
            <div class="lap-bars">
                @foreach ($chartDays as $day)
                    <div class="lap-bar-col">
                        <div class="lap-bar-fill {{ !empty($day['peak']) ? 'is-peak' : '' }}" style="height: {{ (int) $day['pct'] }}%;"></div>
                        <span class="lap-bar-label">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="lap-card">
            <div class="lap-card__header">
                <h2 class="lap-card__title">Ringkasan Audit</h2>
                <span class="lap-chip lap-chip--ok">Sinkron</span>
            </div>
            <ul class="lap-summary-list">
                <li class="lap-summary-row">
                    <span>Selisih timbangan terverifikasi</span>
                    <strong>0,0%</strong>
                </li>
                <li class="lap-summary-row">
                    <span>Petani penerima pembayaran</span>
                    <strong>124 orang</strong>
                </li>
                <li class="lap-summary-row">
                    <span>Pinjaman jatuh tempo bulan ini</span>
                    <strong>5 akun</strong>
                </li>
            </ul>
        </article>
    </section>

    <section class="lap-card lap-stagger">
        <div class="lap-card__header">
            <div class="lap-tabs" role="tablist" aria-label="Jenis laporan">
                <button type="button" class="lap-tab is-active" role="tab" aria-selected="true" data-lap-tab="tbs">Rekap Pembelian TBS</button>
                <button type="button" class="lap-tab" role="tab" aria-selected="false" data-lap-tab="pinjaman">Rekap Pinjaman &amp; Potongan</button>
            </div>
        </div>

        <div data-lap-panel="tbs">
            <div class="lap-table-wrap">
                <table class="lap-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Petani</th>
                            <th>Berat</th>
                            <th>Harga/kg</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="lap-col-action">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tbsRows as $row)
                            <tr data-row data-status="{{ $row['status'] }}">
                                <td><strong>{{ $row['kode'] }}</strong></td>
                                <td>{{ $row['tanggal'] }}</td>
                                <td>{{ $row['petani'] }}</td>
                                <td>{{ $row['berat'] }}</td>
                                <td>{{ $row['harga'] }}</td>
                                <td><strong>{{ $row['total'] }}</strong></td>
                                <td>
                                    <span class="lap-chip {{ $row['status'] === 'selesai' ? 'lap-chip--ok' : 'lap-chip--warn' }}">
                                        {{ ucfirst($row['status']) }}
                                    </span>
                                </td>
                                <td class="lap-col-action">
                                    <button
                                        type="button"
                                        class="lap-btn lap-btn--outline lap-btn--sm"
                                        data-lap-detail='@json($row)'
                                    >Detail</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p data-lap-empty hidden style="color:var(--lap-muted);margin:14px 0 0;">Tidak ada data laporan yang cocok dengan filter.</p>
        </div>

        <div data-lap-panel="pinjaman" hidden>
            <div class="lap-table-wrap">
                <table class="lap-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Petani</th>
                            <th>Pokok</th>
                            <th>Terpotong</th>
                            <th>Sisa Piutang</th>
                            <th>Status</th>
                            <th class="lap-col-action">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pinjamanRows as $row)
                            <tr data-row data-status="{{ $row['status'] }}">
                                <td><strong>{{ $row['kode'] }}</strong></td>
                                <td>{{ $row['petani'] }}</td>
                                <td>{{ $row['pokok'] }}</td>
                                <td>{{ $row['potongan'] }}</td>
                                <td><strong>{{ $row['sisa'] }}</strong></td>
                                <td>
                                    <span class="lap-chip {{ $row['status'] === 'lunas' ? 'lap-chip--ok' : 'lap-chip--info' }}">
                                        {{ ucfirst($row['status']) }}
                                    </span>
                                </td>
                                <td class="lap-col-action">
                                    <button
                                        type="button"
                                        class="lap-btn lap-btn--outline lap-btn--sm"
                                        data-lap-detail='@json($row)'
                                    >Detail</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p data-lap-empty hidden style="color:var(--lap-muted);margin:14px 0 0;">Tidak ada data pinjaman yang cocok dengan filter.</p>
        </div>
    </section>
</div>

<div id="lapDetailModal" class="lap-modal-backdrop" aria-hidden="true">
    <div class="lap-modal" role="dialog" aria-modal="true" aria-labelledby="lapModalTitle">
        <div class="lap-modal__head">
            <div>
                <h2 id="lapModalTitle" class="lap-card__title">Rincian Transaksi Laporan</h2>
                <p style="margin:4px 0 0;font-size:12px;color:var(--lap-muted);">Ringkasan data terfilter dari sistem peron.</p>
            </div>
            <button type="button" class="lap-btn lap-btn--outline lap-btn--sm" data-lap-modal-close>Tutup</button>
        </div>
        <dl id="lapDetailList" class="lap-modal__dl"></dl>
    </div>
</div>

<div id="lapToastWrap" class="lap-toast-wrap" aria-live="polite"></div>
@endsection
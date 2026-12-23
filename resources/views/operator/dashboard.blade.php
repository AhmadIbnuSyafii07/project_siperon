@extends('layouts.operator')

@section('title', 'Dashboard Operator')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/dashboard.css') }}">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>
    <script src="{{ asset('operator/js/modules/dashboard.js') }}" defer></script>
@endpush

@section('content')
@php
    $rows =$rows ?? [
        ['tiket' => 'TKT-01', 'jam' => '07:20', 'inisial' => 'HD', 'petani' => 'H. Darwis', 'kebun' => 'Blok A', 'bruto' => 2600, 'tara' => 600, 'sortasi' => 1.5, 'potongan' => 0, 'bersih' => 4925000, 'status' => 'selesai'],
        ['tiket' => 'TKT-02', 'jam' => '08:05', 'inisial' => 'SA', 'petani' => 'Siti Aminah', 'kebun' => 'Blok B', 'bruto' => 1800, 'tara' => 600, 'sortasi' => 2.0, 'potongan' => 0, 'bersih' => 0, 'status' => 'diproses'],
        ['tiket' => 'TKT-03', 'jam' => '09:00', 'inisial' => 'JP', 'petani' => 'Joko Pranowo', 'kebun' => 'Blok C', 'bruto' => 0, 'tara' => 0, 'sortasi' => 0, 'potongan' => 0, 'bersih' => 0, 'status' => 'menunggu'],
        ['tiket' => 'TKT-04', 'jam' => '09:30', 'inisial' => 'L', 'petani' => 'Lestari', 'kebun' => 'Blok D', 'bruto' => 0, 'tara' => 0, 'sortasi' => 0, 'potongan' => 0, 'bersih' => 0, 'status' => 'menunggu'],
    ];
    $firstName = explode(' ', auth()->user()->name ?? 'Rizky Pratama')[0];
@endphp

<div class="zt-dash" data-operator-dashboard>
    <div class="zt-head">
        <h1>Selamat pagi, <span data-op-user-name>{{ $firstName }}</span></h1>
        <p>Shift pagi 07.00–14.00, Rabu 23 Desember 2026</p>
    </div>

    <section class="zt-kpis">
        <article class="zt-kpi zt-kpi--dark">
            <span>Booking hari ini</span>
            <strong>12</strong>
            <small>6 selesai</small>
            <svg viewBox="0 0 120 26"><polyline points="2,22 28,15 54,19 82,9 118,14" /></svg>
        </article>
        <article class="zt-kpi zt-kpi--forest">
            <span>Tonase masuk</span>
            <strong>24,8 t</strong>
            <small>Netto akhir</small>
            <svg viewBox="0 0 120 26"><polyline points="2,20 30,17 58,12 86,15 118,6" /></svg>
        </article>
        <article class="zt-kpi zt-kpi--gold">
            <span>Pembayaran</span>
            <strong>Rp54,2 jt</strong>
            <small>Bersih ke petani</small>
            <svg viewBox="0 0 120 26"><polyline points="2,23 32,18 62,14 90,10 118,7" /></svg>
        </article>
        <article class="zt-kpi zt-kpi--sage">
            <span>Cicilan masuk</span>
            <strong>Rp6,4 jt</strong>
            <small>Potongan + manual</small>
            <svg viewBox="0 0 120 26"><polyline points="2,21 30,16 58,19 88,11 118,9" /></svg>
        </article>
        <article class="zt-kpi zt-kpi--bronze">
            <span>Siap cair</span>
            <strong>Rp8 jt</strong>
            <small>2 pinjaman</small>
            <svg viewBox="0 0 120 26"><polyline points="2,22 28,20 56,15 86,12 118,8" /></svg>
        </article>
        <article class="zt-kpi zt-kpi--pine">
            <span>Belum dibayar</span>
            <strong>3</strong>
            <small>Transaksi</small>
            <svg viewBox="0 0 120 26"><polyline points="2,10 30,16 58,13 88,19 118,15" /></svg>
        </article>
    </section>

    <section class="zt-grid">
        <div class="zt-col-main">
            <div class="zt-charts-row">
                <div class="zt-card zt-chart-card">
                    <h2>Tonase masuk 7 hari (ton)</h2>
                    <div class="zt-canvas-box">
                        <canvas id="ztTonaseChart"></canvas>
                    </div>
                </div>

                <div class="zt-card zt-donut-card">
                    <h2>Status antrean</h2>
                    <div class="zt-donut-wrap">
                        <canvas id="ztStatusDonut"></canvas>
                        <div class="zt-donut-center">
                            <strong data-donut-total>12</strong>
                        </div>
                    </div>
                    <ul class="zt-legend">
                        <li><span><i style="background:#3A4F35"></i>Selesai</span><b>6</b></li>
                        <li><span><i style="background:#89A383"></i>Timbang &amp; sortasi</span><b>4</b></li>
                        <li><span><i style="background:#C99E4E"></i>Menunggu</span><b>2</b></li>
                    </ul>
                </div>
            </div>

            <div class="zt-pills">
                <button type="button" class="zt-pill is-active" data-filter="all">Semua (12)</button>
                <button type="button" class="zt-pill" data-filter="menunggu">Menunggu (2)</button>
                <button type="button" class="zt-pill" data-filter="diproses">Timbang &amp; sortasi (4)</button>
                <button type="button" class="zt-pill" data-filter="selesai">Selesai (6)</button>
            </div>

            <div class="zt-card">
                <div class="zt-table-head">
                    <h2>Antrean penimbangan TBS</h2>
                    <div class="zt-table-tools">
                        <input type="search" id="ztTableSearch" placeholder="Cari petani / tiket...">
                        <select id="ztStatusFilter" class="zt-filter-select" aria-label="Filter status">
                            <option value="all">Filter</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="zt-table-wrap">
                    <table class="zt-table">
                        <thead>
                            <tr>
                                <th>Tiket</th>
                                <th>Petani</th>
                                <th>Netto</th>
                                <th>Status &amp; aksi</th>
                            </tr>
                        </thead>
                        <tbody id="ztTbody">
                            @foreach ($rows as $r)
                                <tr
                                    data-row
                                    data-tiket="{{ $r['tiket'] }}"
                                    data-jam="{{ $r['jam'] }}"
                                    data-inisial="{{ $r['inisial'] }}"
                                    data-petani="{{ $r['petani'] }}"
                                    data-kebun="{{ $r['kebun'] ?? 'Blok A' }}"
                                    data-bruto="{{ $r['bruto'] }}"
                                    data-tara="{{ $r['tara'] }}"
                                    data-sortasi="{{ $r['sortasi'] }}"
                                    data-potongan="{{ $r['potongan'] ?? 0 }}"
                                    data-bersih="{{ $r['bersih'] ?? 0 }}"
                                    data-status="{{ $r['status'] }}"
                                >
                                    <td><strong>{{ $r['tiket'] }}</strong><small>{{$r['jam'] }}</small></td>
                                    <td><span class="zt-avatar">{{ $r['inisial'] }}</span> <b>{{$r['petani'] }}</b></td>
                                    <td>
                                        @if ($r['bruto'] > 0)
                                            {{ number_format($r['bruto'] -$r['tara'], 0, ',', '.') }} kg
                                        @else
                                            Estimasi {{ $r['tiket'] === 'TKT-03' ? '1.500' : '900' }} kg
                                        @endif
                                    </td>
                                    <td>
                                        <span class="zt-badge zt-badge--{{ $r['status'] }}">{{ ucfirst($r['status']) }}</span>
                                        @if ($r['status'] === 'selesai')
                                            <button type="button" class="zt-act zt-act--forest" data-action="detail">Detail</button>
                                            <button type="button" class="zt-act zt-act--gold" data-action="print">Cetak nota</button>
                                        @elseif ($r['status'] === 'diproses')
                                            <button type="button" class="zt-act zt-act--gold" data-action="edit">Edit</button>
                                            <button type="button" class="zt-act zt-act--forest" data-action="sort">Sortir</button>
                                            <button type="button" class="zt-act zt-act--olive" data-action="pay">Bayar</button>
                                        @else
                                            <button type="button" class="zt-act zt-act--gold" data-action="edit">Mulai timbang</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="zt-table-foot">
                    <span id="ztTableInfo">Menampilkan 4 data</span>
                    <div class="zt-pager">
                        <button type="button" data-page="prev">&lsaquo;</button>
                        <button type="button" class="is-active" data-page="1">1</button>
                        <button type="button" data-page="2">2</button>
                        <button type="button" data-page="3">3</button>
                        <button type="button" data-page="next">&rsaquo;</button>
                    </div>
                </div>
            </div>
        </div>

        <aside class="zt-col-side">
            <div class="zt-card">
                <h2>Pembayaran hari ini</h2>
                <dl class="zt-pay-list">
                    <div><dt><i style="background:#3A4F35"></i>Tunai</dt><dd>Rp32,5 jt</dd></div>
                    <div><dt><i style="background:#89A383"></i>Transfer</dt><dd>Rp21,7 jt</dd></div>
                    <div><dt><i style="background:#C99E4E"></i>Potongan pinjaman</dt><dd>Rp5,9 jt</dd></div>
                    <div><dt><i style="background:#1D251B"></i>Cicilan manual</dt><dd>Rp500 rb</dd></div>
                    <div class="is-total"><dt>Total dibayar</dt><dd>Rp54,2 jt</dd></div>
                </dl>
                <button type="button" class="zt-btn-forest" data-soon-toast="Modul Pembayaran TBS akan diaktifkan berikutnya.">+ Bayar hasil panen</button>
            </div>

            <div class="zt-card">
                <h2>Pinjaman siap cair</h2>
                <div class="zt-loan-row">
                    <span><i style="background:#C99E4E"></i>Siti Aminah &middot; PJM-104</span>
                    <strong>Rp3 jt</strong>
                </div>
                <div class="zt-loan-row">
                    <span><i style="background:#1D251B"></i>Joko Pranowo &middot; PJM-105</span>
                    <strong>Rp5 jt</strong>
                </div>
                <button type="button" class="zt-btn-forest" data-soon-toast="Pencairan pinjaman siap diaktifkan.">Cairkan pinjaman</button>
                <button type="button" class="zt-btn-forest zt-btn-mt" data-soon-toast="Cicilan manual siap diaktifkan.">+ Terima cicilan manual</button>
            </div>

            <div class="zt-card">
                <h2>Aksi cepat</h2>
                <button type="button" class="zt-btn-forest" data-open-modal="create">+ Timbang TBS</button>
            </div>
        </aside>
    </section>

    <div class="op-modal-backdrop" id="ztFormModal" aria-hidden="true">
        <div class="op-modal">
            <div class="op-modal__head">
                <h3 id="ztFormTitle">Input Timbangan TBS</h3>
                <button type="button" class="op-icon-close" data-op-close-modal>&times;</button>
            </div>
            <form id="ztCrudForm" class="op-form">
                <div class="zt-form-grid">
                    <label class="op-field"><span>No. Tiket</span><input type="text" name="tiket" required></label>
                    <label class="op-field"><span>Nama Petani</span><input type="text" name="petani" required></label>
                    <label class="op-field"><span>Bruto (kg)</span><input type="number" name="bruto" min="0" value="1800"></label>
                    <label class="op-field"><span>Tara (kg)</span><input type="number" name="tara" min="0" value="600"></label>
                    <label class="op-field"><span>Sortasi (%)</span><input type="number" name="sortasi" step="0.5" min="0" value="2"></label>
                    <label class="op-field">
                        <span>Status</span>
                        <select name="status">
                            <option value="menunggu">Menunggu</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </label>
                </div>
                <div class="op-modal__foot">
                    <button type="button" class="op-btn op-btn--ghost" data-op-close-modal>Batal</button>
                    <button type="submit" class="op-btn op-btn--primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="op-modal-backdrop" id="ztDetailModal" aria-hidden="true">
        <div class="op-modal op-modal--sm">
            <div class="op-modal__head">
                <h3>Detail Tiket</h3>
                <button type="button" class="op-icon-close" data-op-close-modal>&times;</button>
            </div>
            <dl class="zt-dl" id="ztDetailBody"></dl>
            <div class="op-modal__foot">
                <button type="button" class="op-btn op-btn--primary" data-op-close-modal>Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.petani')

@section('title', 'Dashboard Petani')

@section('content')
<section class="pt-head">
    <div>
        <span class="pt-eyebrow">Portal Petani · Single-Tenant SiPeron</span>
        <h1>Halo, {{ $namaPetani }}</h1>
    </div>
    <span class="pt-status-chip">
        Status: {{ str_replace('_', ' ', $statusVerifikasi) }}
    </span>
</section>

<section class="pt-hero-price" data-harga-kg="{{ $hargaHariIni }}" data-potongan-pct="{{ $pinjaman['potongan_otomatis_pct'] }}">
    <div class="pt-hero-price__main">
        <span class="pt-label">Harga acuan TBS hari ini</span>
        <div class="pt-price-row">
            <strong>Rp{{ number_format($hargaHariIni, 0, ',', '.') }}</strong>
            <span>/kg</span>
            <span class="pt-delta">Naik Rp{{ number_format($selisihHarga, 0, ',', '.') }}</span>
        </div>
        <p class="pt-sub">Estimasi cepat di bawah membantu menghitung hasil bersih sebelum booking antrean.</p>
    </div>

    <div class="pt-estimator">
        <label for="ptEstimasiKg">Simulasi panen (kg)</label>
        <div class="pt-estimator__row">
            <input type="range" id="ptEstimasiKg" min="200" max="8000" step="50" value="1960">
            <span id="ptEstimasiKgLabel">1.960 kg</span>
        </div>
        <div class="pt-estimator__out">
            <span>Perkiraan terima (setelah potong {{ $pinjaman['potongan_otomatis_pct'] }}%)</span>
            <strong id="ptEstimasiHasil">Rp3.430.000</strong>
        </div>
    </div>
</section>

<section class="pt-grid">
    <div class="pt-col-left">
        <div class="pt-quick-actions">
            <a href="{{ route('petani.booking.index') }}" class="pt-action is-primary">
                <strong>Booking</strong>
                <small>Antrean timbang</small>
            </a>
            <a href="{{ route('petani.pinjaman.ajukan') }}" class="pt-action">
                <strong>Pinjam</strong>
                <small>Dana panen</small>
            </a>
            <a href="{{ route('petani.pinjaman.simulasi') }}" class="pt-action">
                <strong>Simulasi</strong>
                <small>Hitung cicilan</small>
            </a>
            <a href="{{ route('petani.riwayat.index') }}" class="pt-action">
                <strong>Riwayat</strong>
                <small>Nota &amp; grading</small>
            </a>
        </div>

        <article class="pt-card pt-card--accent">
            <div class="pt-card__head">
                <span>Sisa pinjaman aktif</span>
                <span class="pt-badge">{{ $pinjaman['persen_lunas'] }}% lunas</span>
            </div>
            <div class="pt-big-num">Rp{{ number_format($pinjaman['sisa_pokok'], 0, ',', '.') }}</div>
            <div class="pt-progress" aria-hidden="true">
                <span style="width: {{ $pinjaman['persen_lunas'] }}%"></span>
            </div>
            <small class="pt-muted">Potongan otomatis saat pencairan TBS peron</small>
        </article>
    </div>

    <div class="pt-col-mid">
        <article class="pt-card">
            <div class="pt-card__head">
                <h2>Jadwal &amp; kabar</h2>
                <span class="pt-muted">Ringkasan</span>
            </div>
            <ul class="pt-feed">
                @foreach ($jadwalKabar as $item)
                    <li>
                        <div>
                            <strong>{{ $item['judul'] }}</strong>
                            <small>{{ $item['meta'] }}</small>
                        </div>
                        <span class="pt-pill">{{ $item['badge'] }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        <article class="pt-card">
            <div class="pt-card__head">
                <h2>Tren harga TBS</h2>
                <span class="pt-muted" id="ptChartHoverLabel">7 hari terakhir</span>
            </div>
            <div class="pt-chart-wrap">
                <svg id="ptTrendSvg" viewBox="0 0 560 175" aria-label="Grafik tren harga TBS">
                    <defs>
                        <linearGradient id="ptAreaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#CA5B1F" stop-opacity="0.45"/>
                            <stop offset="100%" stop-color="#CA5B1F" stop-opacity="0.02"/>
                        </linearGradient>
                    </defs>
                    <path id="ptAreaPath" fill="url(#ptAreaGrad)"></path>
                    <path id="ptLinePath" fill="none" stroke="#E47536" stroke-width="3" stroke-linecap="round"></path>
                    <g id="ptChartDots"></g>
                </svg>
            </div>
            <script type="application/json" id="ptTrendData">@json($trenHarga)</script>
        </article>
    </div>

    <div class="pt-col-right">
        <article class="pt-card">
            <div class="pt-card__head">
                <h2>Penjualan terakhir</h2>
                <span class="pt-pill">{{ $penjualanTerakhir['tiket'] }}</span>
            </div>
            <dl class="pt-kv">
                <div><dt>Tanggal</dt><dd>{{ $penjualanTerakhir['tanggal'] }}</dd></div>
                <div><dt>Grading</dt><dd>{{ $penjualanTerakhir['grading'] }}</dd></div>
                <div><dt>Netto akhir</dt><dd>{{ number_format($penjualanTerakhir['netto_kg'], 0, ',', '.') }} kg</dd></div>
                <div><dt>Potongan pinjaman</dt><dd>Rp{{ number_format($penjualanTerakhir['potongan_pinjaman'], 0, ',', '.') }}</dd></div>
                <div class="is-highlight"><dt>Diterima</dt><dd>Rp{{ number_format($penjualanTerakhir['diterima'], 0, ',', '.') }}</dd></div>
            </dl>
        </article>

        <article class="pt-card">
            <div class="pt-card__head">
                <h2>Kebun saya</h2>
                <span class="pt-muted">{{ count($kebunList) }} lokasi</span>
            </div>
            <div class="pt-kebun-list">
                @foreach ($kebunList as $kebun)
                    <div class="pt-kebun-item">
                        <div class="pt-kebun-icon">{{ strtoupper(mb_substr($kebun['nama'], 0, 1)) }}</div>
                        <div class="pt-kebun-meta">
                            <strong>{{ $kebun['nama'] }}</strong>
                            <small>{{ $kebun['blok'] }} · {{ number_format($kebun['luas'], 1, ',', '.') }} ha · {{ $kebun['umur'] }} th</small>
                        </div>
                        <span class="pt-kebun-tag">{{ $kebun['siap_panen'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>
    </div>
</section>
@endsection
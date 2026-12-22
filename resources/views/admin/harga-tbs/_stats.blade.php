<section class="tbs-stats-grid tbs-stagger">
    <article class="tbs-card">
        <div class="tbs-stat__label">Harga aktif</div>
        <div class="tbs-stat__value" data-countup="{{ $hargaAktif?->harga_per_kg ?? 0 }}" data-prefix="Rp">
            Rp{{ number_format($hargaAktif?->harga_per_kg ?? 0, 0, ',', '.') }}
        </div>
        <span class="tbs-chip tbs-chip--indigo-solid">
            {{ $hargaAktif?->tanggal?->translatedFormat('d M Y') ?? '-' }}
        </span>
    </article>

    <article class="tbs-card">
        <div class="tbs-stat__label">Rata-rata 30 hari</div>
        <div class="tbs-stat__value" data-countup="{{ $stats['rata_rata'] }}" data-prefix="Rp">
            Rp{{ number_format($stats['rata_rata'], 0, ',', '.') }}
        </div>
        @php $mom = $stats['persen_bulan_lalu']; @endphp
        <span class="tbs-chip {{ $mom < 0 ? 'tbs-chip--danger-soft' : 'tbs-chip--indigo-soft' }}">
            {{ $mom >= 0 ? '+' : '-' }}{{ number_format(abs($mom), 1, ',', '.') }}% dari bulan lalu
        </span>
    </article>

    <article class="tbs-card">
        <div class="tbs-stat__label">Tertinggi</div>
        <div class="tbs-stat__value" data-countup="{{ $stats['tertinggi'] }}" data-prefix="Rp">
            Rp{{ number_format($stats['tertinggi'], 0, ',', '.') }}
        </div>
        <span class="tbs-chip tbs-chip--neutral">{{ $stats['tanggal_tertinggi'] }}</span>
    </article>

    <article class="tbs-card">
        <div class="tbs-stat__label">Terendah</div>
        <div class="tbs-stat__value" data-countup="{{ $stats['terendah'] }}" data-prefix="Rp">
            Rp{{ number_format($stats['terendah'], 0, ',', '.') }}
        </div>
        <span class="tbs-chip tbs-chip--neutral">{{ $stats['tanggal_terendah'] }}</span>
    </article>
</section>
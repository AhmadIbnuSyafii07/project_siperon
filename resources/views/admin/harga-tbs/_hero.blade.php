<section class="tbs-hero tbs-stagger">
    <div class="tbs-hero__content">
        <span class="tbs-hero__kicker">MANAJEMEN PERON · HARGA SAWIT</span>
        <h1 class="tbs-hero__title">Harga TBS Harian</h1>
        <p class="tbs-hero__desc">Atur harga beli per kilogram, pantau tren, dan kelola riwayat perubahan harga.</p>
    </div>

    <div class="tbs-hero__price-box">
        <div class="tbs-hero__label">Harga aktif hari ini</div>
        <div class="tbs-hero__price-row">
            <span
                class="tbs-hero__price"
                data-countup="{{ $hargaAktif?->harga_per_kg ?? 0 }}"
                data-prefix="Rp"
            >
                Rp{{ number_format($hargaAktif?->harga_per_kg ?? 0, 0, ',', '.') }}
            </span>
            <span class="tbs-hero__unit">/kg</span>

            @if ($hargaAktif && !is_null($hargaAktif->perubahan_nominal))
                @php $delta = $hargaAktif->perubahan_nominal; @endphp
                <span class="tbs-chip {{ $delta < 0 ? 'tbs-chip--danger-soft' : 'tbs-chip--navy' }}">
                    {{ $delta > 0 ? 'naik' : ($delta < 0 ? 'turun' : 'tetap') }}
                    Rp{{ number_format(abs($delta), 0, ',', '.') }}
                    ({{ number_format(abs((float) $hargaAktif->perubahan_persen), 1, ',', '.') }}%)
                </span>
            @endif
        </div>

        @if ($hargaAktif)
            <div class="tbs-hero__actions">
                <button
                    type="button"
                    class="tbs-chip tbs-chip--navy"
                    data-copy-info="Harga TBS {{ $hargaAktif->tanggal->translatedFormat('d M Y') }}: Rp{{ number_format($hargaAktif->harga_per_kg, 0, ',', '.') }}/kg"
                >
                    Salin Info Harga
                </button>
            </div>
        @endif
    </div>
</section>
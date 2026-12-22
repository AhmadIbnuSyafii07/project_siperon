<section class="tbs-mid-grid tbs-stagger">
    <article class="tbs-card">
        <div class="tbs-card__header">
            <h2 class="tbs-card__title">Tren Harga 30 Hari</h2>
            <span class="tbs-chip tbs-chip--indigo-soft">Rp/kg</span>
        </div>

        <svg
            id="tbsTrendChart"
            class="tbs-chart-svg"
            viewBox="0 0 640 220"
            role="img"
            aria-label="Grafik tren harga TBS 30 hari"
            data-points='@json($chartPoints)'
        ></svg>
    </article>

    <article class="tbs-card">
        <div class="tbs-card__header">
            <h2 class="tbs-card__title">Aktivitas Terakhir</h2>
        </div>

        <ul class="tbs-activity-list">
            @forelse ($aktivitasTerakhir as $log)
                <li class="tbs-activity-item">
                    <span class="tbs-activity-avatar">
                        {{ strtoupper(mb_substr($log->user?->name ?? 'A', 0, 1)) }}
                    </span>
                    <div>
                        <p class="tbs-activity-text">
                            {{ $log->user?->name ?? 'Admin' }} {{ $log->deskripsi }}
                            @if ($log->alasan)
                                ({{ $log->alasan }})
                            @endif
                        </p>
                        <span class="tbs-activity-time">{{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                </li>
            @empty
                <li class="tbs-activity-item">
                    <span class="tbs-activity-time">Belum ada aktivitas tercatat.</span>
                </li>
            @endforelse
        </ul>
    </article>
</section>
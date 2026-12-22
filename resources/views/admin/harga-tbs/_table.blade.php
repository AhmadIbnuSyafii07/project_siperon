<section class="tbs-card tbs-stagger">
    <div class="tbs-card__header">
        <h2 class="tbs-card__title">Riwayat Harga TBS</h2>

        <div class="tbs-toolbar">
            <input
                id="tbsSearchInput"
                type="search"
                class="tbs-input tbs-input--search"
                placeholder="Cari tanggal, harga, atau admin"
                aria-label="Cari tanggal, harga, atau admin"
            >

            <select id="tbsPeriodSelect" class="tbs-select" aria-label="Filter periode">
                <option value="30" selected>30 hari terakhir</option>
                <option value="7">7 hari terakhir</option>
                <option value="90">90 hari terakhir</option>
            </select>

            <a href="{{ route('admin.harga-tbs.export') }}" class="tbs-btn tbs-btn--outline tbs-btn--sm">
                Ekspor Excel
            </a>

            <button
                type="button"
                class="tbs-btn tbs-btn--primary tbs-btn--sm"
                data-open-modal="modalTambah"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Input Harga Terbaru</span>
            </button>
        </div>
    </div>

    <div class="tbs-table-wrap">
        <table class="tbs-table">
            <thead>
                <tr>
                    <th style="width:16%;">TANGGAL</th>
                    <th style="width:14%;">HARGA/KG</th>
                    <th style="width:16%;">PERUBAHAN</th>
                    <th style="width:12%;">OLEH</th>
                    <th style="width:20%;">CATATAN</th>
                    <th style="width:10%;">STATUS</th>
                    <th style="width:12%;">AKSI</th>
                </tr>
            </thead>
            <tbody id="tbsTableBody">
                @forelse ($hargaList as $item)
                    @php
                        $isNew = session('highlighted_id') === $item->id;
                        $searchText = strtolower(
                            $item->tanggal->translatedFormat('d M Y') . ' ' .
                            $item->tanggal->toDateString() . ' ' .
                            $item->harga_per_kg . ' ' .
                            ($item->creator?->name ?? '') . ' ' .
                            ($item->catatan ?? '')
                        );
                    @endphp
                    <tr
                        data-search="{{ $searchText }}"
                        data-date="{{ $item->tanggal->toDateString() }}"
                        @if ($isNew) data-is-new="1" @endif
                    >
                        <td>{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                        <td><strong>Rp{{ number_format($item->harga_per_kg, 0, ',', '.') }}</strong></td>
                        <td>
                            @if (is_null($item->perubahan_nominal))
                                <span class="tbs-chip tbs-chip--neutral">Harga awal</span>
                            @elseif ($item->perubahan_nominal > 0)
                                <span class="tbs-chip tbs-chip--indigo-soft">
                                    +Rp{{ number_format($item->perubahan_nominal, 0, ',', '.') }}
                                    ({{ number_format((float) $item->perubahan_persen, 1, ',', '.') }}%)
                                </span>
                            @elseif ($item->perubahan_nominal < 0)
                                <span class="tbs-chip tbs-chip--danger-soft">
                                    -Rp{{ number_format(abs($item->perubahan_nominal), 0, ',', '.') }}
                                    ({{ number_format(abs((float) $item->perubahan_persen), 1, ',', '.') }}%)
                                </span>
                            @else
                                <span class="tbs-chip tbs-chip--neutral">Rp0 (0,0%)</span>
                            @endif
                        </td>
                        <td>{{ $item->creator?->name ?? 'Admin' }}</td>
                        <td>{{ $item->catatan ?: '-' }}</td>
                        <td>
                            @if ($item->status === 'Aktif')
                                <span class="tbs-chip tbs-chip--indigo-solid">Aktif</span>
                            @else
                                <span class="tbs-chip tbs-chip--neutral">Riwayat</span>
                            @endif
                        </td>
                        <td>
                            <div class="tbs-actions">
                                <button
                                    type="button"
                                    class="tbs-btn tbs-btn--sm tbs-btn--edit-soft"
                                    data-edit-trigger
                                    data-id="{{ $item->id }}"
                                    data-update-url="{{ route('admin.harga-tbs.update', $item) }}"
                                    data-tanggal="{{ $item->tanggal->toDateString() }}"
                                    data-harga="{{ $item->harga_per_kg }}"
                                    data-harga-sebelumnya="{{ $item->harga_sebelumnya ?? $item->harga_per_kg }}"
                                    data-catatan="{{ $item->catatan ?? '' }}"
                                    data-oleh="{{ $item->updater?->name ?? $item->creator?->name ?? 'Admin' }}"
                                    data-diubah="{{ $item->updated_at?->translatedFormat('d M Y') . ' pukul ' . $item->updated_at?->format('H.i') }}"
                                >
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    class="tbs-btn tbs-btn--sm tbs-btn--delete-soft"
                                    data-delete-trigger
                                    data-id="{{ $item->id }}"
                                    data-destroy-url="{{ route('admin.harga-tbs.destroy', $item) }}"
                                    data-tanggal-label="{{ $item->tanggal->translatedFormat('d M Y') }}"
                                    data-harga="{{ $item->harga_per_kg }}"
                                    data-is-active="{{ $item->status === 'Aktif' ? '1' : '0' }}"
                                >
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#5B6088;padding:24px;">
                            Belum ada data harga TBS.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="tbs-table-footer">
        <div>
            Menampilkan {{ $hargaList->firstItem() ?? 0 }}–{{ $hargaList->lastItem() ?? 0 }} dari {{ $hargaList->total() }} data
        </div>
        <div class="tbs-pagination">
            @if ($hargaList->onFirstPage())
                <span aria-disabled="true">&lsaquo;</span>
            @else
                <a href="{{ $hargaList->previousPageUrl() }}" aria-label="Halaman sebelumnya">&lsaquo;</a>
            @endif

            @foreach ($hargaList->getUrlRange(1, $hargaList->lastPage()) as $page => $url)
                @if ($page === $hargaList->currentPage())
                    <span class="is-active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($hargaList->hasMorePages())
                <a href="{{ $hargaList->nextPageUrl() }}" aria-label="Halaman berikutnya">&rsaquo;</a>
            @else
                <span aria-disabled="true">&rsaquo;</span>
            @endif
        </div>
    </div>
</section>
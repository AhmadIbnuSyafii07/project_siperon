@extends('layouts.operator')

@section('title', 'Sortasi & Grading')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/sortasi-pembayaran.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('operator/js/modules/sortasi-grading.js') }}" defer></script>
@endpush

@section('content')
<div
    class="sp-wrap"
    data-sortasi-grading
    data-harga-per-kg="{{ $hargaPerKg }}"
    data-store-url="{{ route('operator.sortasi.store') }}"
    data-update-url-template="{{ route('operator.sortasi.update', ['tiket' => '__TIKET__']) }}"
>
    <div class="sp-head">
        <div>
            <h1>Sortasi &amp; grading</h1>
            <p>Potongan sortasi otomatis menghitung netto akhir &amp; estimasi nilai TBS (Rp{{ number_format($hargaPerKg, 0, ',', '.') }}/kg)</p>
        </div>
        <button type="button" class="sp-btn-primary" id="sgOpenCreate">+ Input sortasi</button>
    </div>

    <section class="sp-kpis">
        <article class="sp-kpi sp-kpi--forest"><span>Total antrean</span><strong id="sgKpiTotal">{{ count($items) }}</strong></article>
        <article class="sp-kpi sp-kpi--gold"><span>Rata-rata sortasi</span><strong id="sgKpiAvg">0%</strong></article>
        <article class="sp-kpi sp-kpi--dark"><span>Netto akhir</span><strong id="sgKpiNetto">0 kg</strong></article>
    </section>

    <section class="sp-card">
        <div class="sp-toolbar">
            <h2>Daftar sortasi &amp; grading</h2>
            <div class="sp-tools">
                <input type="search" id="sgSearch" placeholder="Cari petani / tiket...">
                <select id="sgGradeFilter" class="sp-select" aria-label="Filter grade">
                    <option value="all">Semua grade</option>
                    <option value="A">Grade A</option>
                    <option value="B">Grade B</option>
                    <option value="C">Grade C</option>
                </select>
            </div>
        </div>

        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Petani</th>
                        <th>Netto awal</th>
                        <th>Grade</th>
                        <th>Sortasi</th>
                        <th>Netto akhir</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="sgTbody">
                    @foreach ($items as $item)
                        <tr
                            data-row
                            data-tiket="{{ $item['tiket'] }}"
                            data-jam="{{ $item['jam'] }}"
                            data-inisial="{{ $item['inisial'] }}"
                            data-petani="{{ $item['petani'] }}"
                            data-kebun="{{ $item['kebun'] }}"
                            data-netto-awal="{{ $item['netto_awal'] }}"
                            data-grade="{{ $item['grade'] }}"
                            data-sortasi="{{ $item['sortasi_persen'] }}"
                            data-netto-akhir="{{ $item['netto_akhir'] }}"
                            data-status="{{ $item['status'] }}"
                        >
                            <td><strong>{{ $item['tiket'] }}</strong><small>{{ $item['jam'] }}</small></td>
                            <td><span class="sp-avatar">{{ $item['inisial'] }}</span> <b>{{ $item['petani'] }}</b></td>
                            <td>{{ number_format($item['netto_awal'], 0, ',', '.') }} kg</td>
                            <td><span class="sp-grade sp-grade--{{ $item['grade'] }}">{{ $item['grade'] }}</span></td>
                            <td>{{ number_format($item['sortasi_persen'], 1, ',', '.') }}%</td>
                            <td><strong>{{ number_format($item['netto_akhir'], 0, ',', '.') }} kg</strong></td>
                            <td><span class="sp-badge sp-badge--{{ $item['status'] }}">{{ ucfirst($item['status']) }}</span></td>
                            <td>
                                <button type="button" class="sp-act sp-act--gold" data-action="edit">Grading</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="op-modal-backdrop" id="sgModal" aria-hidden="true">
        <div class="op-modal sp-modal">
            <div class="sp-modal__head">
                <h3 id="sgModalTitle">Input sortasi &amp; grading</h3>
                <button type="button" class="sp-modal__close" data-op-close-modal>&times;</button>
            </div>
            <form id="sgForm">
                <div class="sp-modal__body">
                    <div class="sp-modal__grid">
                        <label class="sp-field"><span>No. Tiket</span><input type="text" name="tiket" id="sgTiket" required></label>
                        <label class="sp-field"><span>Petani</span><input type="text" name="petani" id="sgPetani" required></label>
                        <label class="sp-field"><span>Kebun</span><input type="text" name="kebun" id="sgKebun" value="Blok A" required></label>
                        <label class="sp-field"><span>Netto awal (kg)</span><input type="number" name="netto_awal" id="sgNettoAwal" min="1" value="1500" required></label>
                        <label class="sp-field">
                            <span>Grade</span>
                            <select name="grade" id="sgGrade">
                                <option value="A">Grade A</option>
                                <option value="B">Grade B</option>
                                <option value="C">Grade C</option>
                            </select>
                        </label>
                        <label class="sp-field"><span>Sortasi (%)</span><input type="number" name="sortasi_persen" id="sgSortasi" min="0" max="50" step="0.5" value="2" required></label>
                        <label class="sp-field"><span>Netto akhir (otomatis)</span><input type="text" id="sgNettoAkhir" readonly></label>
                        <label class="sp-field">
                            <span>Status</span>
                            <select name="status" id="sgStatus">
                                <option value="menunggu">Menunggu</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </label>
                    </div>
                </div>
                <div class="sp-modal__foot">
                    <button type="button" class="sp-btn-cancel" data-op-close-modal>Batal</button>
                    <button type="submit" class="sp-btn-save">Simpan grading</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
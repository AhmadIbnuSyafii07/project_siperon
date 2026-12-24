@extends('layouts.operator')

@section('title', 'Pembayaran TBS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/sortasi-pembayaran.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('operator/js/modules/pembayaran-tbs.js') }}" defer></script>
@endpush

@section('content')
<div
    class="sp-wrap"
    data-pembayaran-tbs
    data-harga-per-kg="{{ $hargaPerKg }}"
    data-pay-url-template="{{ route('operator.pembayaran.pay', ['tiket' => '__TIKET__']) }}"
>
    <div class="sp-head">
        <div>
            <h1>Pembayaran TBS</h1>
            <p>Hitung nilai kotor, potongan pinjaman, dan pencairan bersih ke petani</p>
        </div>
    </div>

    <section class="sp-kpis">
        <article class="sp-kpi sp-kpi--forest"><span>Total dibayar</span><strong id="pbKpiPaid">Rp0</strong></article>
        <article class="sp-kpi sp-kpi--gold"><span>Potongan pinjaman</span><strong id="pbKpiPot">Rp0</strong></article>
        <article class="sp-kpi sp-kpi--dark"><span>Belum dibayar</span><strong id="pbKpiUnpaid">0</strong></article>
    </section>

    <section class="sp-card">
        <div class="sp-toolbar">
            <h2>Daftar pembayaran hasil panen</h2>
            <div class="sp-tools">
                <input type="search" id="pbSearch" placeholder="Cari petani / tiket...">
                <select id="pbStatusFilter" class="sp-select" aria-label="Filter status pembayaran">
                    <option value="all">Semua status</option>
                    <option value="belum_dibayar">Belum dibayar</option>
                    <option value="lunas">Lunas</option>
                </select>
            </div>
        </div>

        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Petani</th>
                        <th>Netto akhir</th>
                        <th>Nilai kotor</th>
                        <th>Potongan</th>
                        <th>Bersih</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pbTbody">
                    @foreach ($payments as $p)
                        <tr
                            data-row
                            data-tiket="{{ $p['tiket'] }}"
                            data-jam="{{ $p['jam'] }}"
                            data-inisial="{{ $p['inisial'] }}"
                            data-petani="{{ $p['petani'] }}"
                            data-kebun="{{ $p['kebun'] }}"
                            data-grade="{{ $p['grade'] }}"
                            data-netto="{{ $p['netto_akhir'] }}"
                            data-bruto-rp="{{ $p['bruto_rp'] }}"
                            data-potongan="{{ $p['potongan_pinjaman'] }}"
                            data-bersih-rp="{{ $p['bersih_rp'] }}"
                            data-metode="{{ $p['metode'] }}"
                            data-status="{{ $p['status'] }}"
                        >
                            <td><strong>{{ $p['tiket'] }}</strong><small>{{ $p['jam'] }}</small></td>
                            <td><span class="sp-avatar">{{ $p['inisial'] }}</span> <b>{{ $p['petani'] }}</b></td>
                            <td>{{ number_format($p['netto_akhir'], 0, ',', '.') }} kg</td>
                            <td>Rp{{ number_format($p['bruto_rp'], 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($p['potongan_pinjaman'], 0, ',', '.') }}</td>
                            <td><strong>Rp{{ number_format($p['bersih_rp'], 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="sp-badge sp-badge--{{ $p['status'] === 'lunas' ? 'selesai' : 'menunggu' }}">
                                    {{ $p['status'] === 'lunas' ? 'Lunas (' . ucfirst($p['metode']) . ')' : 'Belum dibayar' }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="sp-act sp-act--forest" data-action="pay">
                                    {{ $p['status'] === 'lunas' ? 'Lihat nota' : 'Bayar' }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="op-modal-backdrop" id="pbModal" aria-hidden="true">
        <div class="op-modal sp-modal">
            <div class="sp-modal__head">
                <h3 id="pbModalTitle">Pembayaran hasil panen</h3>
                <button type="button" class="sp-modal__close" data-op-close-modal>&times;</button>
            </div>
            <form id="pbForm">
                <div class="sp-modal__body">
                    <div class="sp-modal__grid">
                        <label class="sp-field"><span>Petani</span><input type="text" id="pbPetani" readonly></label>
                        <label class="sp-field"><span>Netto akhir</span><input type="text" id="pbNetto" readonly></label>
                        <label class="sp-field"><span>Nilai kotor</span><input type="text" id="pbBrutoRp" readonly></label>
                        <label class="sp-field"><span>Potongan pinjaman (Rp)</span><input type="number" name="potongan_pinjaman" id="pbPotongan" min="0" step="1000" required></label>
                        <label class="sp-field">
                            <span>Metode bayar</span>
                            <select name="metode" id="pbMetode">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </label>
                        <label class="sp-field"><span>Bersih diterima (otomatis)</span><input type="text" id="pbBersihRp" readonly></label>
                    </div>
                </div>
                <div class="sp-modal__foot">
                    <button type="button" class="sp-btn-cancel" data-op-close-modal>Batal</button>
                    <button type="submit" class="sp-btn-save" id="pbSubmitBtn">Konfirmasi bayar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
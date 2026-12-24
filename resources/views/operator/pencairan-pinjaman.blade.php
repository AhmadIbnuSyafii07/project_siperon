@extends('layouts.operator')

@section('title', 'Pencairan Pinjaman')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/pinjaman-cicilan.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('operator/js/modules/pencairan-pinjaman.js') }}" defer></script>
@endpush

@section('content')
<div
    class="pc-wrap"
    data-pencairan-pinjaman
    data-disburse-url-template="{{ route('operator.pinjaman.disburse', ['kode' => '__KODE__']) }}"
>
    <div class="pc-head">
        <div>
            <h1>Pencairan pinjaman</h1>
            <p>Verifikasi metode pencairan dan catat realisasi pinjaman petani</p>
        </div>
    </div>

    <section class="pc-kpis">
        <article class="pc-kpi pc-kpi--gold"><span>Siap cair</span><strong id="pcKpiReady">Rp0</strong></article>
        <article class="pc-kpi pc-kpi--forest"><span>Sudah dicairkan</span><strong id="pcKpiDone">Rp0</strong></article>
        <article class="pc-kpi pc-kpi--dark"><span>Total antrean</span><strong id="pcKpiCount">{{ count($loans) }}</strong></article>
    </section>

    <section class="pc-card">
        <div class="pc-toolbar">
            <h2>Daftar pengajuan pinjaman</h2>
            <div class="pc-tools">
                <input type="search" id="pcSearch" placeholder="Cari petani / kode...">
                <select id="pcStatusFilter" class="pc-select" aria-label="Filter status">
                    <option value="all">Semua status</option>
                    <option value="siap_cair">Siap cair</option>
                    <option value="dicairkan">Dicairkan</option>
                </select>
            </div>
        </div>

        <div class="pc-table-wrap">
            <table class="pc-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Petani</th>
                        <th>Kebun</th>
                        <th>Nominal cair</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pcTbody">
                    @foreach ($loans as $loan)
                        <tr
                            data-row
                            data-kode="{{ $loan['kode'] }}"
                            data-tanggal="{{ $loan['tanggal'] }}"
                            data-inisial="{{ $loan['inisial'] }}"
                            data-petani="{{ $loan['petani'] }}"
                            data-kebun="{{ $loan['kebun'] }}"
                            data-nominal="{{ $loan['nominal_cair'] }}"
                            data-sisa="{{ $loan['sisa_pinjaman'] }}"
                            data-metode="{{ $loan['metode'] }}"
                            data-status="{{ $loan['status'] }}"
                        >
                            <td><strong>{{ $loan['kode'] }}</strong><small>{{ $loan['tanggal'] }}</small></td>
                            <td><span class="pc-avatar">{{ $loan['inisial'] }}</span> <b>{{ $loan['petani'] }}</b></td>
                            <td>{{ $loan['kebun'] }}</td>
                            <td><strong>Rp{{ number_format($loan['nominal_cair'], 0, ',', '.') }}</strong></td>
                            <td>{{ ucfirst($loan['metode']) }}</td>
                            <td>
                                <span class="pc-badge pc-badge--{{ $loan['status'] === 'dicairkan' ? 'selesai' : 'menunggu' }}">
                                    {{ $loan['status'] === 'dicairkan' ? 'Dicairkan' : 'Siap cair' }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="pc-act {{ $loan['status'] === 'dicairkan' ? 'pc-act--forest' : 'pc-act--gold' }}" data-action="cairkan">
                                    {{ $loan['status'] === 'dicairkan' ? 'Bukti cair' : 'Cairkan' }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="op-modal-backdrop" id="pcModal" aria-hidden="true">
        <div class="op-modal pc-modal">
            <div class="pc-modal__head">
                <h3 id="pcModalTitle">Pencairan pinjaman</h3>
                <button type="button" class="pc-modal__close" data-op-close-modal>&times;</button>
            </div>
            <form id="pcForm">
                <div class="pc-modal__body">
                    <div class="pc-modal__grid">
                        <label class="pc-field"><span>Petani</span><input type="text" id="pcPetani" readonly></label>
                        <label class="pc-field"><span>Nominal cair</span><input type="text" id="pcNominal" readonly></label>
                        <label class="pc-field">
                            <span>Metode pencairan</span>
                            <select name="metode" id="pcMetode">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </label>
                        <label class="pc-field"><span>Catatan</span><input type="text" name="catatan" id="pcCatatan" placeholder="Opsional"></label>
                    </div>
                </div>
                <div class="pc-modal__foot">
                    <button type="button" class="pc-btn-cancel" data-op-close-modal>Batal</button>
                    <button type="submit" class="pc-btn-save" id="pcSubmitBtn">Konfirmasi cairkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@extends('layouts.operator')

@section('title', 'Cicilan Manual')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/pinjaman-cicilan.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('operator/js/modules/cicilan-manual.js') }}" defer></script>
@endpush

@section('content')
<div
    class="pc-wrap"
    data-cicilan-manual
    data-store-url="{{ route('operator.cicilan.store') }}"
>
    <div class="pc-head">
        <div>
            <h1>Cicilan manual</h1>
            <p>Catat pembayaran cicilan pinjaman di luar potongan hasil panen</p>
        </div>
        <button type="button" class="pc-btn-primary" id="cmOpenCreate">+ Terima cicilan</button>
    </div>

    <section class="pc-kpis">
        <article class="pc-kpi pc-kpi--forest"><span>Cicilan masuk</span><strong id="cmKpiSum">Rp0</strong></article>
        <article class="pc-kpi pc-kpi--gold"><span>Jumlah transaksi</span><strong id="cmKpiCount">{{ count($installments) }}</strong></article>
        <article class="pc-kpi pc-kpi--dark"><span>Sisa pinjaman aktif</span><strong id="cmKpiRem">Rp0</strong></article>
    </section>

    <section class="pc-card">
        <div class="pc-toolbar">
            <h2>Riwayat cicilan manual</h2>
            <div class="pc-tools">
                <input type="search" id="cmSearch" placeholder="Cari petani / kode...">
            </div>
        </div>

        <div class="pc-table-wrap">
            <table class="pc-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Petani</th>
                        <th>No. Pinjaman</th>
                        <th>Nominal</th>
                        <th>Sisa sesudah</th>
                        <th>Metode</th>
                    </tr>
                </thead>
                <tbody id="cmTbody">
                    @foreach ($installments as $row)
                        <tr
                            data-row
                            data-kode="{{ $row['kode'] }}"
                            data-jam="{{ $row['jam'] }}"
                            data-inisial="{{ $row['inisial'] }}"
                            data-petani="{{ $row['petani'] }}"
                            data-pinjaman="{{ $row['pinjaman_kode'] }}"
                            data-nominal="{{ $row['nominal'] }}"
                            data-sisa="{{ $row['sisa_sesudah'] }}"
                            data-metode="{{ $row['metode'] }}"
                        >
                            <td><strong>{{ $row['kode'] }}</strong><small>{{ $row['jam'] }}</small></td>
                            <td><span class="pc-avatar">{{ $row['inisial'] }}</span> <b>{{ $row['petani'] }}</b></td>
                            <td>{{ $row['pinjaman_kode'] }}</td>
                            <td><strong>Rp{{ number_format($row['nominal'], 0, ',', '.') }}</strong></td>
                            <td>Rp{{ number_format($row['sisa_sesudah'], 0, ',', '.') }}</td>
                            <td>{{ ucfirst($row['metode']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="op-modal-backdrop" id="cmModal" aria-hidden="true">
        <div class="op-modal pc-modal">
            <div class="pc-modal__head">
                <h3>Terima cicilan manual</h3>
                <button type="button" class="pc-modal__close" data-op-close-modal>&times;</button>
            </div>
            <form id="cmForm">
                <div class="pc-modal__body">
                    <div class="pc-modal__grid">
                        <label class="pc-field">
                            <span>Pinjaman aktif</span>
                            <select name="pinjaman_kode" id="cmPinjaman" required>
                                @foreach ($loans as $loan)
                                    <option value="{{ $loan['kode'] }}" data-sisa="{{ $loan['sisa_pinjaman'] }}">
                                        {{ $loan['kode'] }} · {{ $loan['petani'] }} (Sisa Rp{{ number_format($loan['sisa_pinjaman'], 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label class="pc-field"><span>Nominal cicilan (Rp)</span><input type="number" name="nominal" id="cmNominal" min="1000" step="1000" value="500000" required></label>
                        <label class="pc-field">
                            <span>Metode</span>
                            <select name="metode" id="cmMetode">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </label>
                    </div>
                </div>
                <div class="pc-modal__foot">
                    <button type="button" class="pc-btn-cancel" data-op-close-modal>Batal</button>
                    <button type="submit" class="pc-btn-save">Simpan cicilan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
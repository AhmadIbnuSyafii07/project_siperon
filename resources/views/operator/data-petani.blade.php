@extends('layouts.operator')

@section('title', 'Data Petani')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/petani-riwayat-laporan.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('operator/js/modules/data-petani.js') }}" defer></script>
@endpush

@section('content')
<div
    class="pr-wrap"
    data-data-petani
    data-store-url="{{ route('operator.petani.store') }}"
    data-update-url-template="{{ route('operator.petani.update', ['kode' => '__KODE__']) }}"
>
    <div class="pr-head">
        <div>
            <h1>Data petani</h1>
            <p>Kelola profil petani, blok kebun, luas lahan, dan status keanggotaan</p>
        </div>
        <button type="button" class="pr-btn-primary" id="dpOpenCreate">+ Tambah petani</button>
    </div>

    <section class="pr-kpis">
        <article class="pr-kpi pr-kpi--forest"><span>Petani aktif</span><strong id="dpKpiActive">{{ count($farmers) }}</strong></article>
        <article class="pr-kpi pr-kpi--gold"><span>Total luas kebun</span><strong id="dpKpiArea">0 ha</strong></article>
        <article class="pr-kpi pr-kpi--dark"><span>Sisa pinjaman</span><strong id="dpKpiLoan">Rp0</strong></article>
    </section>

    <section class="pr-card">
        <div class="pr-toolbar">
            <h2>Daftar petani</h2>
            <div class="pr-tools">
                <input type="search" id="dpSearch" placeholder="Cari nama / blok / kode...">
                <select id="dpStatusFilter" class="pr-select" aria-label="Filter status">
                    <option value="all">Semua status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="pr-table-wrap">
            <table class="pr-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Petani</th>
                        <th>Telepon</th>
                        <th>Kebun</th>
                        <th>Sisa pinjaman</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="dpTbody">
                    @foreach ($farmers as $f)
                        <tr
                            data-row
                            data-kode="{{ $f['kode'] }}"
                            data-inisial="{{ $f['inisial'] }}"
                            data-nama="{{ $f['nama'] }}"
                            data-telepon="{{ $f['telepon'] }}"
                            data-kebun="{{ $f['kebun'] }}"
                            data-luas="{{ $f['luas_ha'] }}"
                            data-pinjaman="{{ $f['sisa_pinjaman'] }}"
                            data-status="{{ $f['status'] }}"
                        >
                            <td><strong>{{ $f['kode'] }}</strong></td>
                            <td><span class="pr-avatar">{{ $f['inisial'] }}</span> <b>{{ $f['nama'] }}</b></td>
                            <td>{{ $f['telepon'] }}</td>
                            <td>{{ $f['kebun'] }} ({{ number_format($f['luas_ha'], 1, ',', '.') }} ha)</td>
                            <td>Rp{{ number_format($f['sisa_pinjaman'], 0, ',', '.') }}</td>
                            <td>
                                <span class="pr-badge pr-badge--{{ $f['status'] === 'aktif' ? 'selesai' : 'menunggu' }}">
                                    {{ ucfirst($f['status']) }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="pr-act pr-act--gold" data-action="edit">Edit</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="op-modal-backdrop" id="dpModal" aria-hidden="true">
        <div class="op-modal pr-modal">
            <div class="pr-modal__head">
                <h3 id="dpModalTitle">Tambah petani</h3>
                <button type="button" class="pr-modal__close" data-op-close-modal>&times;</button>
            </div>
            <form id="dpForm">
                <div class="pr-modal__body">
                    <div class="pr-modal__grid">
                        <label class="pr-field"><span>Nama petani</span><input type="text" name="nama" id="dpNama" required></label>
                        <label class="pr-field"><span>No. Telepon</span><input type="text" name="telepon" id="dpTelepon" required></label>
                        <label class="pr-field"><span>Kebun / Blok</span><input type="text" name="kebun" id="dpKebun" value="Blok A" required></label>
                        <label class="pr-field"><span>Luas lahan (ha)</span><input type="number" name="luas_ha" id="dpLuas" min="0.1" step="0.1" value="2.0" required></label>
                        <label class="pr-field">
                            <span>Status</span>
                            <select name="status" id="dpStatus">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </label>
                    </div>
                </div>
                <div class="pr-modal__foot">
                    <button type="button" class="pr-btn-cancel" data-op-close-modal>Batal</button>
                    <button type="submit" class="pr-btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
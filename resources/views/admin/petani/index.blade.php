@extends('layouts.admin')

@section('title', 'Data Petani')

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/css/modules/petani.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('admin/js/modules/petani.js') }}" defer></script>
@endpush

@section('content')
<div class="ptn-page" data-petani-app>
    <section class="ptn-hero">
        <div>
            <span class="ptn-hero__kicker">Direktori Mitra Peron</span>
            <h1 class="ptn-hero__title">Data Petani</h1>
            <p class="ptn-hero__desc">Kelola profil petani, luas kebun per blok, status keaktifan, dan pantauan piutang.</p>
        </div>
        <div class="ptn-hero__actions">
            <button type="button" class="ptn-btn ptn-btn--outline" data-ptn-export>Ekspor CSV</button>
            <button type="button" class="ptn-btn ptn-btn--indigo" data-ptn-add>+ Tambah Petani</button>
        </div>
    </section>

    <section class="ptn-kpis">
        <article class="ptn-kpi"><div class="ptn-kpi__label">Total Petani</div><div class="ptn-kpi__val">124</div><div class="ptn-kpi__sub">Terdaftar di SiPeron</div></article>
        <article class="ptn-kpi"><div class="ptn-kpi__label">Status Aktif</div><div class="ptn-kpi__val">118</div><div class="ptn-kpi__sub">Siap setor TBS</div></article>
        <article class="ptn-kpi"><div class="ptn-kpi__label">Total Luas Kebun</div><div class="ptn-kpi__val">342,6 ha</div><div class="ptn-kpi__sub">Blok A, B, C</div></article>
        <article class="ptn-kpi"><div class="ptn-kpi__label">Punya Piutang</div><div class="ptn-kpi__val">24</div><div class="ptn-kpi__sub">Potongan otomatis panen</div></article>
    </section>

    <section class="ptn-card">
        <div class="ptn-toolbar">
            <input type="search" class="ptn-input" placeholder="Cari nama, kode, NIK, atau HP..." data-petani-search>
            <select class="ptn-select" data-petani-blok>
                <option value="all">Semua Blok</option>
                <option value="Blok A">Blok A</option>
                <option value="Blok B">Blok B</option>
                <option value="Blok C">Blok C</option>
            </select>
            <select class="ptn-select" data-petani-status>
                <option value="all">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
            <button type="button" class="ptn-btn ptn-btn--outline" data-petani-reset>Reset</button>
        </div>

        <div class="ptn-table-wrap">
            <table class="ptn-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Petani</th>
                        <th>Blok</th>
                        <th>Luas</th>
                        <th>Piutang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody data-petani-tbody>
                    @foreach ($petani as $p)
                        <tr
                            data-row
                            data-kode="{{ $p['kode'] }}"
                            data-nama="{{ $p['nama'] }}"
                            data-nik="{{ $p['nik'] }}"
                            data-hp="{{ $p['hp'] }}"
                            data-blok="{{ $p['blok'] }}"
                            data-luas="{{ $p['luas'] }}"
                            data-piutang="{{ $p['piutang'] }}"
                            data-status="{{ $p['status'] }}"
                        >
                            <td><strong>{{ $p['kode'] }}</strong></td>
                            <td>
                                <div><strong>{{ $p['nama'] }}</strong></div>
                                <div style="font-size:11px;color:var(--ptn-muted);">NIK: {{ $p['nik'] }} · {{ $p['hp'] }}</div>
                            </td>
                            <td>{{ $p['blok'] }}</td>
                            <td>{{ $p['luas'] }} ha</td>
                            <td><strong>{{ $p['piutang'] }}</strong></td>
                            <td>
                                <span class="ptn-badge {{ $p['status'] === 'aktif' ? 'ptn-badge--ok' : 'ptn-badge--off' }}">
                                    {{ ucfirst($p['status']) }}
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <button type="button" class="ptn-btn ptn-btn--outline ptn-btn--sm" data-ptn-detail>Profil</button>
                                    <button type="button" class="ptn-btn ptn-btn--outline ptn-btn--sm" data-ptn-edit>Edit</button>
                                    <button type="button" class="ptn-btn ptn-btn--outline ptn-btn--sm" data-ptn-toggle>{{ $p['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p data-petani-empty hidden style="margin:14px 0 0;color:var(--ptn-muted);">Tidak ada data petani yang cocok.</p>
    </section>

    <div id="ptnFormModal" class="ptn-modal-backdrop" aria-hidden="true">
        <div class="ptn-modal">
            <h2 id="ptnFormTitle" style="margin:0 0 14px;font-size:20px;">Tambah Data Petani</h2>
            <form id="ptnForm">
                <div class="ptn-grid-2">
                    <div class="ptn-field"><label>Kode</label><input name="kode" class="ptn-input" required></div>
                    <div class="ptn-field"><label>Nama Lengkap</label><input name="nama" class="ptn-input" required></div>
                    <div class="ptn-field"><label>NIK</label><input name="nik" class="ptn-input" required></div>
                    <div class="ptn-field"><label>No. HP</label><input name="hp" class="ptn-input" required></div>
                    <div class="ptn-field">
                        <label>Blok</label>
                        <select name="blok" class="ptn-select">
                            <option value="Blok A">Blok A</option>
                            <option value="Blok B">Blok B</option>
                            <option value="Blok C">Blok C</option>
                        </select>
                    </div>
                    <div class="ptn-field"><label>Luas (ha)</label><input name="luas" type="number" step="0.1" class="ptn-input" required></div>
                    <div class="ptn-field"><label>Piutang</label><input name="piutang" class="ptn-input" value="Rp0"></div>
                    <div class="ptn-field">
                        <label>Status</label>
                        <select name="status" class="ptn-select">
                            <option value="aktif">aktif</option>
                            <option value="nonaktif">nonaktif</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:10px;">
                    <button type="button" class="ptn-btn ptn-btn--outline" data-ptn-close>Batal</button>
                    <button type="submit" class="ptn-btn ptn-btn--primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="ptnDetailModal" class="ptn-modal-backdrop" aria-hidden="true">
        <div class="ptn-modal">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <h2 style="margin:0;font-size:20px;">Profil Petani</h2>
                <button type="button" class="ptn-btn ptn-btn--outline ptn-btn--sm" data-ptn-close>Tutup</button>
            </div>
            <div id="ptnDetailBody" style="font-size:14px;line-height:1.7;"></div>
        </div>
    </div>

    <div id="ptnToastWrap" class="ptn-toast-wrap" aria-live="polite"></div>
</div>
@endsection
@extends('layouts.admin')

@section('title', 'Persetujuan Pinjaman')

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/css/modules/pinjaman.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('admin/js/modules/pinjaman.js') }}" defer></script>
@endpush

@section('content')
<div class="pjm-page" data-pinjaman-app>
    <section class="pjm-hero">
        <div>
            <span style="display:inline-flex;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,.16);font-size:11px;font-weight:700;text-transform:uppercase;">Antrean Kredit Petani</span>
            <h1 class="pjm-hero__title">Persetujuan Pinjaman</h1>
            <p class="pjm-hero__desc">Tinjau pengajuan pinjaman, estimasi bunga flat, dan putuskan persetujuan atau penolakan.</p>
        </div>
        <a href="{{ route('admin.kebijakan.index') }}" class="pjm-btn pjm-btn--outline" style="text-decoration:none;">Atur Kebijakan</a>
    </section>

    <section class="pjm-kpis">
        <article class="pjm-kpi"><div class="pjm-kpi__label">Menunggu Review</div><div id="pjmKpiMenunggu" class="pjm-kpi__val">0</div><div class="pjm-kpi__sub">Perlu tindakan admin</div></article>
        <article class="pjm-kpi"><div class="pjm-kpi__label">Disetujui</div><div id="pjmKpiDisetujui" class="pjm-kpi__val">0</div><div class="pjm-kpi__sub">Siap pencairan</div></article>
        <article class="pjm-kpi"><div class="pjm-kpi__label">Nominal Menunggu</div><div id="pjmKpiNominal" class="pjm-kpi__val">Rp0</div><div class="pjm-kpi__sub">Akumulasi antrean</div></article>
        <article class="pjm-kpi"><div class="pjm-kpi__label">Batas Potongan</div><div class="pjm-kpi__val">30%</div><div class="pjm-kpi__sub">Per setoran panen</div></article>
    </section>

    <section class="pjm-card">
        <div class="pjm-toolbar">
            <input type="search" class="pjm-input" placeholder="Cari kode, nama petani, atau blok..." data-pjm-search>
            <select class="pjm-select" data-pjm-status>
                <option value="all">Semua Status</option>
                <option value="menunggu">Menunggu</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>
            <button type="button" class="pjm-btn pjm-btn--outline" data-pjm-reset>Reset</button>
        </div>

        <div class="pjm-table-wrap">
            <table class="pjm-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Petani</th>
                        <th>Nominal</th>
                        <th>Tenor</th>
                        <th>Tujuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody data-pjm-tbody>
                    @foreach ($pengajuan as $item)
                        <tr
                            data-row
                            data-kode="{{ $item['kode'] }}"
                            data-petani="{{ $item['petani'] }}"
                            data-blok="{{ $item['blok'] }}"
                            data-nominal="{{ $item['nominal'] }}"
                            data-tenor="{{ $item['tenor'] }}"
                            data-tujuan="{{ $item['tujuan'] }}"
                            data-status="{{ $item['status'] }}"
                        >
                            <td><strong>{{ $item['kode'] }}</strong></td>
                            <td>
                                <div><strong>{{ $item['petani'] }}</strong></div>
                                <div style="font-size:11px;color:var(--pjm-muted);">{{ $item['blok'] }}</div>
                            </td>
                            <td><strong>Rp{{ number_format($item['nominal'], 0, ',', '.') }}</strong></td>
                            <td>{{ $item['tenor'] }} bln</td>
                            <td>
                                <div>{{ $item['tujuan'] }}</div>
                                <div data-pjm-note hidden style="font-size:11px;color:var(--pjm-danger);margin-top:3px;"></div>
                            </td>
                            <td><span class="pjm-pill pjm-pill--{{ $item['status'] }}" data-pjm-pill>{{ ucfirst($item['status']) }}</span></td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <button type="button" class="pjm-btn pjm-btn--outline" data-pjm-detail>Detail</button>
                                    <button type="button" class="pjm-btn pjm-btn--ok" data-pjm-approve>Setujui</button>
                                    <button type="button" class="pjm-btn pjm-btn--no" data-pjm-reject>Tolak</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p data-pjm-empty hidden style="margin:14px 0 0;color:var(--pjm-muted);">Tidak ada pengajuan pinjaman yang cocok.</p>
    </section>

    <div id="pjmDetailModal" class="pjm-modal-backdrop" aria-hidden="true">
        <div class="pjm-modal">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <h2 style="margin:0;font-size:20px;">Rincian Pinjaman</h2>
                <button type="button" class="pjm-btn pjm-btn--outline" data-pjm-close>Tutup</button>
            </div>
            <div id="pjmDetailBody" style="font-size:14px;line-height:1.7;"></div>
        </div>
    </div>

    <div id="pjmRejectModal" class="pjm-modal-backdrop" aria-hidden="true">
        <div class="pjm-modal">
            <h2 style="margin:0 0 4px;font-size:20px;">Tolak Pengajuan Pinjaman</h2>
            <p id="pjmRejectTarget" style="margin:0 0 12px;font-size:13px;color:var(--pjm-muted);"></p>
            <form id="pjmRejectForm">
                <textarea name="alasan" rows="3" class="pjm-textarea" required placeholder="Tuliskan alasan penolakan..."></textarea>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                    <button type="button" class="pjm-btn pjm-btn--outline" data-pjm-close>Batal</button>
                    <button type="submit" class="pjm-btn pjm-btn--no">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>

    <div id="pjmToastWrap" class="pjm-toast-wrap" aria-live="polite"></div>
</div>
@endsection
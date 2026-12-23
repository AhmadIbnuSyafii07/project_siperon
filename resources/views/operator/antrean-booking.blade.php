@extends('layouts.operator')

@section('title', 'Antrean Booking')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/antrean-booking.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('operator/js/modules/antrean-booking.js') }}" defer></script>
@endpush

@section('content')
<div class="ab-wrap" data-antrean-booking data-update-url-template="{{ route('operator.antrean.status', ['tiket' => '__TIKET__']) }}">
    <div class="ab-head">
        <h1>Antrean booking</h1>
        <p>Ubah status: terjadwal, datang, selesai, batal</p>
    </div>

    <section class="ab-card">
        <div class="ab-toolbar">
            <h2>Antrean booking</h2>
            <div class="ab-tools">
                <input type="search" id="abSearch" placeholder="Cari petani / tiket...">
                <select id="abStatusFilter" class="ab-filter-btn" aria-label="Filter status">
                    <option value="all">Filter</option>
                    <option value="menunggu">Menunggu / Terjadwal</option>
                    <option value="diproses">Diproses / Datang</option>
                    <option value="selesai">Selesai</option>
                    <option value="batal">Batal</option>
                </select>
            </div>
        </div>

        <div class="ab-table-wrap">
            <table class="ab-table">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Petani</th>
                        <th>Kebun</th>
                        <th>Tonase</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="abTbody">
                    @foreach ($bookings as $b)
                        <tr
                            data-row
                            data-tiket="{{ $b['tiket'] }}"
                            data-jam="{{ $b['jam'] }}"
                            data-tanggal="{{ $b['tanggal'] ?? '23/12/2026 ' . $b['jam'] }}"
                            data-inisial="{{ $b['inisial'] }}"
                            data-petani="{{ $b['petani'] }}"
                            data-kebun="{{ $b['kebun'] }}"
                            data-tonase="{{ $b['tonase'] }}"
                            data-status="{{ $b['status'] }}"
                            data-booking-status="{{ $b['status_booking'] ?? ($b['status'] === 'selesai' ? 'selesai' : ($b['status'] === 'diproses' ? 'datang' : 'terjadwal')) }}"
                            data-catatan="{{ $b['catatan'] ?? '-' }}"
                        >
                            <td><strong>{{ $b['tiket'] }}</strong><small>{{ $b['jam'] }}</small></td>
                            <td><span class="ab-avatar">{{ $b['inisial'] }}</span> <b>{{ $b['petani'] }}</b></td>
                            <td>{{ $b['kebun'] }}</td>
                            <td>{{ $b['tonase'] }}</td>
                            <td><span class="ab-badge ab-badge--{{ $b['status'] }}">{{ $b['badge'] }}</span></td>
                            <td>
                                <button type="button" class="ab-btn ab-btn--forest" data-action="detail">Detail</button>
                                <button type="button" class="ab-btn ab-btn--gold" data-action="status">Ubah status</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="ab-foot">
            <span id="abInfo">Menampilkan {{ count($bookings) }} data</span>
            <div class="ab-pager">
                <button type="button" data-page="prev">&lsaquo;</button>
                <button type="button" class="is-active" data-page="1">1</button>
                <button type="button" data-page="2">2</button>
                <button type="button" data-page="3">3</button>
                <button type="button" data-page="next">&rsaquo;</button>
            </div>
        </div>
    </section>

    <div class="op-modal-backdrop" id="abDetailStatusModal" aria-hidden="true">
        <div class="op-modal ab-modal">
            <div class="ab-modal__head">
                <h3 id="abModalTitle">Detail &amp; status booking</h3>
                <button type="button" class="ab-modal__close" data-op-close-modal aria-label="Tutup">&times;</button>
            </div>

            <form id="abDetailStatusForm" class="ab-modal__form">
                <div class="ab-modal__body">
                    <div class="ab-modal__grid">
                        <label class="ab-field">
                            <span>Petani</span>
                            <input type="text" id="abFieldPetani" readonly>
                        </label>
                        <label class="ab-field">
                            <span>Kebun</span>
                            <input type="text" id="abFieldKebun" readonly>
                        </label>
                        <label class="ab-field">
                            <span>Tanggal</span>
                            <input type="text" id="abFieldTanggal" readonly>
                        </label>
                        <label class="ab-field">
                            <span>Estimasi</span>
                            <input type="text" id="abFieldEstimasi" readonly>
                        </label>
                        <label class="ab-field">
                            <span>Status</span>
                            <select name="status" id="abFieldStatus" required>
                                <option value="terjadwal">Terjadwal</option>
                                <option value="datang">Datang</option>
                                <option value="selesai">Selesai</option>
                                <option value="batal">Batal</option>
                            </select>
                        </label>
                    </div>
                </div>

                <div class="ab-modal__foot">
                    <button type="button" class="ab-btn-cancel" data-op-close-modal>Batal</button>
                    <button type="submit" class="ab-btn-save">Simpan status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
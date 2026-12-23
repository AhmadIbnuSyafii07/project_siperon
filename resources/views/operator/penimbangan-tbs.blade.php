@extends('layouts.operator')

@section('title', 'Penimbangan TBS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('operator/css/modules/penimbangan-tbs.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('operator/js/modules/penimbangan-tbs.js') }}" defer></script>
@endpush

@section('content')
<div
    class="pt-wrap"
    data-penimbangan-tbs
    data-store-url="{{ route('operator.penimbangan.store') }}"
    data-item-url-template="{{ route('operator.penimbangan.update', ['tiket' => '__TIKET__']) }}"
>
    <div class="pt-head">
        <div>
            <h1>Penimbangan TBS</h1>
            <p>Netto dihitung otomatis dari bruto dikurangi tara</p>
        </div>
        <button type="button" class="pt-add-btn" id="ptOpenCreate">+ Tambah timbangan</button>
    </div>

    <section class="pt-card">
        <div class="pt-toolbar">
            <h2>Penimbangan TBS</h2>
            <div class="pt-tools">
                <input type="search" id="ptSearch" placeholder="Cari petani / tiket...">
                <select id="ptFilter" class="pt-filter" aria-label="Filter kebun">
                    <option value="all">Filter</option>
                    <option value="Blok A">Blok A</option>
                    <option value="Blok B">Blok B</option>
                    <option value="Blok C">Blok C</option>
                    <option value="Blok D">Blok D</option>
                </select>
            </div>
        </div>

        <div class="pt-table-wrap">
            <table class="pt-table">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Petani</th>
                        <th>Bruto</th>
                        <th>Tara</th>
                        <th>Netto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="ptTbody">
                    @foreach ($items as $item)
                        @php $netto = max(0, (int) $item['bruto'] - (int) $item['tara']); @endphp
                        <tr
                            data-row
                            data-tiket="{{ $item['tiket'] }}"
                            data-jam="{{ $item['jam'] }}"
                            data-inisial="{{ $item['inisial'] }}"
                            data-petani="{{ $item['petani'] }}"
                            data-kebun="{{ $item['kebun'] }}"
                            data-bruto="{{ $item['bruto'] }}"
                            data-tara="{{ $item['tara'] }}"
                            data-netto="{{ $netto }}"
                            data-can-edit="{{ !empty($item['can_edit']) ? '1' : '0' }}"
                            data-can-delete="{{ !empty($item['can_delete']) ? '1' : '0' }}"
                        >
                            <td><strong>{{ $item['tiket'] }}</strong><small>{{ $item['jam'] }}</small></td>
                            <td><span class="pt-avatar">{{ $item['inisial'] }}</span> <b>{{ $item['petani'] }}</b></td>
                            <td>{{ number_format($item['bruto'], 0, ',', '.') }}</td>
                            <td>{{ number_format($item['tara'], 0, ',', '.') }}</td>
                            <td>{{ number_format($netto, 0, ',', '.') }} kg</td>
                            <td>
                                <button type="button" class="pt-act pt-act--forest" data-action="detail">Detail</button>
                                @if (!empty($item['can_edit']))
                                    <button type="button" class="pt-act pt-act--gold" data-action="edit">Edit</button>
                                @endif
                                @if (!empty($item['can_delete']))
                                    <button type="button" class="pt-act pt-act--danger" data-action="delete">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pt-foot">
            <span id="ptInfo">Menampilkan {{ count($items) }} data</span>
            <div class="pt-pager">
                <button type="button" data-page="prev">&lsaquo;</button>
                <button type="button" class="is-active" data-page="1">1</button>
                <button type="button" data-page="2">2</button>
                <button type="button" data-page="3">3</button>
                <button type="button" data-page="next">&rsaquo;</button>
            </div>
        </div>
    </section>

    <div class="op-modal-backdrop" id="ptFormModal" aria-hidden="true">
        <div class="op-modal pt-modal">
            <div class="pt-modal__head">
                <h3 id="ptModalTitle">Tambah timbangan</h3>
                <button type="button" class="pt-modal__close" data-op-close-modal aria-label="Tutup">&times;</button>
            </div>

            <form id="ptForm" class="pt-modal__form">
                <div class="pt-modal__body">
                    <div class="pt-modal__grid">
                        <label class="pt-field">
                            <span>Petani</span>
                            <select name="petani" id="ptPetani" required>
                                @foreach ($petaniOptions as $opt)
                                    <option value="{{ $opt['nama'] }}">{{ $opt['nama'] }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="pt-field">
                            <span>Kebun</span>
                            <select name="kebun" id="ptKebun" required>
                                <option value="Blok A">Blok A</option>
                                <option value="Blok B">Blok B</option>
                                <option value="Blok C">Blok C</option>
                                <option value="Blok D">Blok D</option>
                            </select>
                        </label>
                        <label class="pt-field">
                            <span>Bruto</span>
                            <input type="number" name="bruto" id="ptBruto" min="0" step="1" value="2450" required>
                        </label>
                        <label class="pt-field">
                            <span>Tara</span>
                            <input type="number" name="tara" id="ptTara" min="0" step="1" value="950" required>
                        </label>
                        <label class="pt-field">
                            <span>Netto (otomatis)</span>
                            <input type="text" id="ptNettoPreview" value="1.500 kg" readonly>
                        </label>
                    </div>
                </div>

                <div class="pt-modal__foot">
                    <button type="button" class="pt-btn-cancel" data-op-close-modal>Batal</button>
                    <button type="submit" class="pt-btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="op-modal-backdrop" id="ptDetailModal" aria-hidden="true">
        <div class="op-modal pt-modal pt-modal--sm">
            <div class="pt-modal__head">
                <h3 id="ptDetailTitle">Detail timbangan</h3>
                <button type="button" class="pt-modal__close" data-op-close-modal aria-label="Tutup">&times;</button>
            </div>
            <div class="pt-modal__body">
                <dl class="pt-dl" id="ptDetailBody"></dl>
            </div>
            <div class="pt-modal__foot">
                <button type="button" class="pt-btn-save" data-op-close-modal>Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
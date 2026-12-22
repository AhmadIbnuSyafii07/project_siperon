@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div>
        <h1 style="margin:0;font-size:28px;">Dashboard Admin</h1>
        <p style="margin:4px 0 0;color:#64748b;font-size:14px;">Ringkasan peron per Senin, 21 Desember 2026</p>
    </div>

    <section class="kpi-grid">
        <div class="admin-card">
            <div style="font-size:13px;color:#64748b;">Pembelian TBS bulan ini</div>
            <div class="kpi-value">{{ $summary['pembelian_bulan_ini'] }}</div>
            <span class="pill-soft">{{ $summary['pertumbuhan_bulan'] }}</span>
        </div>
        <div class="admin-card">
            <div style="font-size:13px;color:#64748b;">Total piutang pinjaman</div>
            <div class="kpi-value">{{ $summary['total_piutang'] }}</div>
            <span class="pill-soft">{{ $summary['pinjaman_aktif_info'] }}</span>
        </div>
        <div class="admin-card">
            <div style="font-size:13px;color:#64748b;">Petani aktif</div>
            <div class="kpi-value">{{ $summary['petani_aktif'] }}</div>
            <span class="pill-soft">{{ $summary['menunggu_verifikasi_info'] }}</span>
        </div>
        <div class="admin-card">
            <div style="font-size:13px;color:#64748b;">Pinjaman menunggu</div>
            <div class="kpi-value">{{ $summary['pinjaman_menunggu'] }}</div>
            <span class="pill-soft">perlu persetujuan</span>
        </div>
    </section>

    <section class="panel-grid-2">
        <div class="admin-card">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h2 style="margin:0;font-size:16px;">Pembelian TBS 7 Hari (ton)</h2>
                <button type="button" class="btn">Ekspor PDF</button>
            </div>
            <div class="bar-chart">
                @foreach ($chart7Hari as $bar)
                    <div class="bar-item">
                        <div class="bar-fill {{ $bar['highlight'] ? 'is-peak' : '' }}" style="height: {{ min(100, $bar['value'] * 9) }}%;"></div>
                        <span style="font-size:12px;color:#64748b;">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="admin-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <h2 style="margin:0;font-size:16px;">Harga TBS Harian</h2>
                <button type="button" class="btn btn-primary">Tambah Harga</button>
            </div>
            <table class="admin-table">
                <thead><tr><th>Tanggal</th><th>Harga/kg</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach ($hargaHarian as $row)
                        <tr data-searchable-row>
                            <td>{{ $row['tanggal'] }}</td>
                            <td>{{ $row['harga'] }}</td>
                            <td>
                                <button type="button" class="btn">Ubah</button>
                                <button type="button" class="btn btn-danger-soft" data-confirm-action="Hapus data harga ini?">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel-grid-2">
        <div class="admin-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <h2 style="margin:0;font-size:16px;">Persetujuan Pinjaman</h2>
                <span class="pill-soft">5 menunggu</span>
            </div>
            @foreach ($pengajuanPinjaman as $item)
                <div class="list-row" data-searchable-row>
                    <strong>{{ $item['petani'] }}</strong>
                    <span>{{ $item['nominal'] }}</span>
                    <span>{{ $item['tenor'] }}</span>
                    <div style="display:flex;flex-direction:column;gap:4px;">
                        <button type="button" class="btn btn-primary">Setujui</button>
                        <button type="button" class="btn btn-danger-soft">Tolak</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="admin-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <h2 style="margin:0;font-size:16px;">Kebijakan Pinjaman</h2>
                <button type="button" class="btn">Ubah</button>
            </div>
            <div class="list-row"><span>Bunga flat</span><strong>{{ $kebijakan['bunga_flat'] }}</strong></div>
            <div class="list-row"><span>Plafon maksimal</span><strong>{{ $kebijakan['plafon_maks'] }}</strong></div>
            <div class="list-row"><span>Tenor maksimal</span><strong>{{ $kebijakan['tenor_maks'] }}</strong></div>
            <div class="list-row"><span>Potongan per panen</span><strong>{{ $kebijakan['potongan_maks'] }}</strong></div>
            <div class="list-row"><span>Denda</span><strong>{{ $kebijakan['denda'] }}</strong></div>
        </div>
    </section>

    <section class="panel-grid-2">
        <div class="admin-card">
            <h2 style="margin:0 0 10px;font-size:16px;">Verifikasi Petani Baru</h2>
            @foreach ($verifikasiPetani as $petani)
                <div class="list-row" data-searchable-row>
                    <span><strong>{{ $petani['nama'] }}</strong> · {{ $petani['info'] }}</span>
                    <div style="display:flex;gap:6px;">
                        <button type="button" class="btn btn-primary">Setujui</button>
                        <button type="button" class="btn">Tolak</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="admin-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <h2 style="margin:0;font-size:16px;">Pengumuman</h2>
                <button type="button" class="btn">Tambah</button>
            </div>
            @foreach ($pengumuman as $info)
                <div class="list-row" data-searchable-row>
                    <span>{{ $info }}</span>
                    <div style="display:flex;gap:6px;">
                        <button type="button" class="btn">Ubah</button>
                        <button type="button" class="btn btn-danger-soft">Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
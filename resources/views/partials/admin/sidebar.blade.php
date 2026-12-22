@php
    $menus = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard'],
        ['label' => 'Data Petani', 'route' => 'admin.petani.index'],
        ['label' => 'Verifikasi Petani', 'route' => 'admin.verifikasi.index'],
        ['label' => 'Akun Operator', 'route' => 'admin.operator.index'],
        ['label' => 'Harga TBS', 'route' => 'admin.harga.index'],
        ['label' => 'Kebijakan Pinjaman', 'route' => 'admin.kebijakan.index'],
        ['label' => 'Persetujuan Pinjaman', 'route' => 'admin.pinjaman.index'],
        ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index'],
        ['label' => 'Laporan', 'route' => 'admin.laporan.index'],
        ['label' => 'Log Aktivitas', 'route' => 'admin.log.index'],
        ['label' => 'Konfigurasi Sistem', 'route' => 'admin.konfigurasi.index'],
    ];
@endphp

<aside class="admin-sidebar">
    <div>
        <div class="admin-brand">
            <span class="admin-brand-badge">S</span>
            <span>SiPeron</span>
        </div>

        <nav class="admin-nav" aria-label="Menu Admin">
            @foreach ($menus as $menu)
                <a
                    href="{{ route($menu['route']) }}"
                    class="admin-nav-link {{ request()->routeIs($menu['route']) ? 'is-active' : '' }}"
                >
                    {{ $menu['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="admin-profile-box">
        <strong>{{ auth()->user()->name ?? 'Bu Rina' }}</strong>
        <div>Admin · SiPeron</div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:8px;">
            @csrf
            <button type="submit" class="btn" style="width:100%;">Keluar</button>
        </form>
    </div>
</aside>
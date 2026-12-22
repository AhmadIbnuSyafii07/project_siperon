@php
    $menus = [
        ['group' => 'Utama', 'label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
        ['group' => 'Utama', 'label' => 'Harga TBS', 'route' => 'admin.harga-tbs.index', 'pattern' => 'admin.harga-tbs.*'],
        ['group' => 'Utama', 'label' => 'Laporan', 'route' => 'admin.laporan.index', 'pattern' => 'admin.laporan.*'],

        ['group' => 'Petani', 'label' => 'Data Petani', 'route' => 'admin.petani.index', 'pattern' => 'admin.petani.*'],
        ['group' => 'Petani', 'label' => 'Verifikasi Petani', 'route' => 'admin.verifikasi-petani.index', 'pattern' => 'admin.verifikasi-petani.*'],

        ['group' => 'Pinjaman', 'label' => 'Persetujuan Pinjaman', 'route' => 'admin.pinjaman.index', 'pattern' => 'admin.pinjaman.*'],
        ['group' => 'Pinjaman', 'label' => 'Kebijakan Pinjaman', 'route' => 'admin.kebijakan.index', 'pattern' => 'admin.kebijakan.*'],

        ['group' => 'Sistem', 'label' => 'Akun Operator', 'route' => 'admin.operator.index', 'pattern' => 'admin.operator.*'],
        ['group' => 'Sistem', 'label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*'],
        ['group' => 'Sistem', 'label' => 'Log Aktivitas', 'route' => 'admin.log.index', 'pattern' => 'admin.log.*'],
        ['group' => 'Sistem', 'label' => 'Konfigurasi Sistem', 'route' => 'admin.konfigurasi.index', 'pattern' => 'admin.konfigurasi.*'],
    ];

    $groupedMenus = collect($menus)->groupBy('group');
    $userName = auth()->user()->name ?? 'Bu Rina';
@endphp

<aside class="admin-sidebar sp-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand sp-brand">
        <span class="admin-brand-badge sp-brand__mark">S</span>
        <span class="sp-brand__text">SiPeron</span>
    </a>

    <nav class="admin-nav sp-nav" aria-label="Menu Admin">
        @foreach ($groupedMenus as $groupName => $items)
            <div class="sp-nav__section">{{ $groupName }}</div>

            @foreach ($items as $menu)
                @php
                    $href = Route::has($menu['route']) ? route($menu['route']) : '#';
                    $isActive = request()->routeIs($menu['pattern']);
                @endphp
                <a
                    href="{{ $href }}"
                    class="admin-nav-link sp-nav__link {{ $isActive ? 'is-active' : '' }}"
                    @if ($isActive) aria-current="page" @endif
                >
                    <span class="sp-nav__dot" aria-hidden="true"></span>
                    <span>{{ $menu['label'] }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>

    <div class="admin-profile-box sp-profile sp-profile--row">
        <div class="sp-profile__meta">
            <strong class="sp-profile__name">{{ $userName }}</strong>
            <div class="sp-profile__role">Admin</div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="sp-profile__form">
            @csrf
            <button type="submit" class="btn sp-profile__logout">Keluar</button>
        </form>
    </div>
</aside>
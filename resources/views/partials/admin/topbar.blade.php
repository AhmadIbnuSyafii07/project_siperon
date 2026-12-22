@php
    $adminUser = auth()->user();
    $adminName = $adminUser->name ?? 'Bu Rina';
    $adminRole = $adminUser->role_label ?? ($adminUser->role ?? 'Admin');
    $adminInitial = strtoupper(mb_substr($adminName, 0, 1));
    $envBadge = app()->environment('production') ? 'Production' : strtoupper(app()->environment());
    $pageTitle = trim($__env->yieldContent('title', 'Dashboard Admin'));
    $notifCount = $notifCount ?? 3;
@endphp

<header class="sp-header" data-sp-header>
    <div class="sp-header__left">
        <button type="button" class="sp-icon-btn sp-sidebar-toggle" data-sidebar-toggle aria-label="Buka atau tutup sidebar" aria-expanded="false">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <nav class="sp-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            @hasSection('breadcrumb')
                @yield('breadcrumb')
            @elseif ($pageTitle !== 'Dashboard Admin')
                <span class="sp-breadcrumb__sep">/</span>
                <span class="sp-breadcrumb__current">{{ $pageTitle }}</span>
            @else
                <span class="sp-breadcrumb__sep">/</span>
                <span class="sp-breadcrumb__current">Dashboard Admin</span>
            @endif
        </nav>
    </div>

    <div class="sp-header__right">
        <label class="sp-global-search" for="spGlobalSearch">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-3.5-3.5" stroke-linecap="round" />
            </svg>
            <input
                id="spGlobalSearch"
                type="search"
                placeholder="Cari data, petani, transaksi"
                autocomplete="off"
            >
            <kbd class="sp-kbd">Ctrl+K</kbd>
        </label>

        <span class="sp-env-pill" title="Lingkungan sistem aktif">{{ $envBadge }}</span>

        <div class="sp-dropdown" data-dropdown>
            <button type="button" class="sp-btn-quick" data-dropdown-trigger aria-expanded="false">
                <span>+ Tambah Data</span>
            </button>
            <div class="sp-dropdown__menu sp-dropdown__menu--right" role="menu">
                <a href="{{ route('admin.harga-tbs.index') }}?create=1" class="sp-dropdown__item" role="menuitem">Input Harga TBS</a>
                @if (Route::has('admin.petani.create'))
                    <a href="{{ route('admin.petani.create') }}" class="sp-dropdown__item" role="menuitem">Tambah Petani</a>
                @endif
                @if (Route::has('admin.pengumuman.index'))
                    <a href="{{ route('admin.pengumuman.index') }}" class="sp-dropdown__item" role="menuitem">Buat Pengumuman</a>
                @endif
            </div>
        </div>

        <div class="sp-dropdown" data-dropdown>
            <button type="button" class="sp-pill-btn" data-dropdown-trigger aria-expanded="false">
                Notifikasi ({{ $notifCount }})
            </button>
            <div class="sp-dropdown__menu sp-dropdown__menu--right sp-dropdown__menu--wide" role="menu">
                <div class="sp-dropdown__head">
                    <strong>Notifikasi Sistem</strong>
                    <span>{{ $notifCount }} baru</span>
                </div>
                <div class="sp-notif-item">
                    <strong>Verifikasi Petani</strong>
                    <span>3 pengajuan KTP menunggu persetujuan.</span>
                </div>
                <div class="sp-notif-item">
                    <strong>Update Harga TBS</strong>
                    <span>Patokan harga harian sudah tersinkronisasi.</span>
                </div>
            </div>
        </div>

        <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="sp-pill-btn">
            Lihat Situs
        </a>

        <button type="button" class="sp-icon-btn" data-theme-toggle aria-label="Ganti tema gelap atau terang" title="Toggle Dark/Light Mode">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div class="sp-dropdown" data-dropdown>
            <button type="button" class="sp-avatar-btn" data-dropdown-trigger aria-expanded="false" title="{{ $adminName }} ({{ $adminRole }})">
                {{ $adminInitial }}
            </button>
            <div class="sp-dropdown__menu sp-dropdown__menu--right" role="menu">
                <div class="sp-dropdown__head">
                    <strong>{{ $adminName }}</strong>
                    <span>{{ $adminRole }}</span>
                </div>
                @if (Route::has('admin.profil.index'))
                    <a href="{{ route('admin.profil.index') }}" class="sp-dropdown__item" role="menuitem">Profil Saya</a>
                @endif
                @if (Route::has('admin.konfigurasi.index'))
                    <a href="{{ route('admin.konfigurasi.index') }}" class="sp-dropdown__item" role="menuitem">Pengaturan Akun</a>
                @endif
                @if (Route::has('admin.log.index'))
                    <a href="{{ route('admin.log.index') }}" class="sp-dropdown__item" role="menuitem">Log Aktivitas</a>
                @endif
                <div class="sp-dropdown__divider"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sp-dropdown__item sp-dropdown__item--danger" role="menuitem">Logout</button>
                </form>
            </div>
        </div>
    </div>
</header>
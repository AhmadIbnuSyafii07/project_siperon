<!DOCTYPE html>
<html lang="id" data-theme="olive">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Operator') — SiPeron</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('operator/css/shell.css') }}">
    @stack('styles')
    <script src="{{ asset('operator/js/shell.js') }}" defer></script>
    @stack('scripts')
</head>
<body class="op-body">
    @php
        $operatorName = auth()->user()->name ?? 'Rizky Pratama';
        $initials = collect(explode(' ',$operatorName))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'RP';
    @endphp

    <div class="op-shell">
        <header class="op-topbar">
            <div class="op-brand">
                <div class="op-brand__logo">S</div>
                <div>
                    <div class="op-brand__title">SiPeron</div>
                    <div class="op-brand__sub">Jual TBS Mudah</div>
                </div>
            </div>

            <button type="button" class="op-burger" id="opSidebarToggle" aria-label="Toggle Sidebar">&#9776;</button>

            <div class="op-search">
                <input type="search" id="opGlobalSearch" placeholder="Cari booking, petani, no. tiket..." autocomplete="off">
            </div>

            <div class="op-topbar__right">
                <span class="op-pill-dark">23 Des 2026</span>
                <span class="op-pill-dark">Shift pagi</span>
                <button type="button" class="op-pill-dark op-pill-btn" data-op-notif-toast>5</button>
                <button type="button" class="op-theme-btn" data-op-theme-toggle aria-label="Ganti tema">&#9789;</button>
                <button type="button" class="op-user-btn" data-op-open-profile title="Klik untuk ubah foto & profil">
                    <span class="op-avatar" data-op-avatar-box>
                        <img data-op-avatar-img alt="Foto Operator" hidden>
                        <span data-op-avatar-text>{{ $initials }}</span>
                    </span>
                    <span class="op-user-meta">
                        <strong data-op-user-name>{{ $operatorName }}</strong>
                        <small>Operator</small>
                    </span>
                </button>
            </div>
        </header>

        <div class="op-workspace">
            <aside class="op-sidebar" id="opSidebar">
                <nav class="op-nav" aria-label="Menu Operator">
                    <a href="{{ route('operator.dashboard') }}" class="op-nav__item is-active">Dashboard</a>
                    <a href="{{ route('operator.antrean.index') }}" class="op-nav__item {{ request()->routeIs('operator.antrean.*') ? 'is-active' : '' }}">Antrean Booking</a>
                    <a href="{{ route('operator.penimbangan.index') }}" class="op-nav__item {{ request()->routeIs('operator.penimbangan.*') ? 'is-active' : '' }}">Penimbangan TBS</a>
                    <a href="{{ route('operator.sortasi.index') }}" class="op-nav__item {{ request()->routeIs('operator.sortasi.*') ? 'is-active' : '' }}">Sortasi &amp; Grading</a>
                    <a href="{{ route('operator.pembayaran.index') }}" class="op-nav__item {{ request()->routeIs('operator.pembayaran.*') ? 'is-active' : '' }}">Pembayaran TBS</a>
                    <a href="{{ route('operator.pinjaman.index') }}" class="op-nav__item {{ request()->routeIs('operator.pinjaman.*') ? 'is-active' : '' }}">Pencairan Pinjaman</a>
                    <a href="{{ route('operator.cicilan.index') }}" class="op-nav__item {{ request()->routeIs('operator.cicilan.*') ? 'is-active' : '' }}">Cicilan Manual</a>
                    <a href="{{ route('operator.petani.index') }}" class="op-nav__item {{ request()->routeIs('operator.petani.*') ? 'is-active' : '' }}">Data Petani</a>
                    <a href="{{ route('operator.riwayat.index') }}" class="op-nav__item {{ request()->routeIs('operator.riwayat.*') ? 'is-active' : '' }}">Riwayat Transaksi</a>
                    <a href="{{ route('operator.laporan.index') }}" class="op-nav__item {{ request()->routeIs('operator.laporan.*') ? 'is-active' : '' }}">Laporan Harian</a>
                </nav>

                <div class="op-price-card">
                    <span>Harga TBS hari ini</span>
                    <strong id="opSidebarHarga">Rp2.500/kg</strong>
                    <small>Berlaku 23 Des 2026</small>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="op-logout-wrap">
                    @csrf
                    <button type="submit" class="op-logout-link">Keluar</button>
                </form>
            </aside>

            <main class="op-main">
                @yield('content')
            </main>
        </div>
    </div>

    <div class="op-modal-backdrop" id="opProfileModal" aria-hidden="true">
        <div class="op-modal op-modal--sm">
            <div class="op-modal__head">
                <h3>Profil &amp; Foto Operator</h3>
                <button type="button" class="op-icon-close" data-op-close-modal>&times;</button>
            </div>
            <form id="opProfileForm" class="op-form">
                <div class="op-avatar-upload">
                    <span class="op-avatar op-avatar--lg" data-op-avatar-box>
                        <img data-op-avatar-img alt="Preview Avatar" hidden>
                        <span data-op-avatar-text>{{ $initials }}</span>
                    </span>
                    <div>
                        <label class="op-btn op-btn--soft" for="opAvatarInput">Pilih Foto</label>
                        <input id="opAvatarInput" type="file" accept="image/*" hidden>
                        <div class="op-hint">PNG/JPG/WEBP maks. 2 MB</div>
                    </div>
                </div>
                <label class="op-field">
                    <span>Nama Tampilan</span>
                    <input type="text" name="display_name" value="{{ $operatorName }}" required>
                </label>
                <div class="op-modal__foot">
                    <button type="button" class="op-btn op-btn--ghost" data-op-reset-avatar>Reset</button>
                    <button type="submit" class="op-btn op-btn--primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="op-toast-stack" id="opToastStack" aria-live="polite"></div>
</body>
</html>
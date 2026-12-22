<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — SiPeron</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/css/base.css') }}">
<link rel="stylesheet" href="{{ asset('admin/css/shell.css') }}">
    @stack('styles')
    <script src="{{ asset('admin/js/admin.js') }}" defer></script>
</head>
<body class="admin-body" @yield('body_attrs')>
    <div class="admin-frame">
        <div class="admin-shell">
            @include('partials.admin.sidebar')

            <div class="admin-main">
                @include('partials.admin.topbar')
                <main class="admin-content">@yield('content')</main>
            </div>
        </div>

        @php
            $patokanHarga = $footerHargaAktif ?? ($hargaAktif->harga_per_kg ?? null);
            $patokanLabel =$patokanHarga
                ? 'TBS Rp' . number_format((int) $patokanHarga, 0, ',', '.') . '/kg'
                : 'TBS Rp2.500/kg';
        @endphp

        <footer class="sp-footer" aria-label="Footer sistem">
            <div class="sp-footer__left">
                <span>&copy; 2026 SiPeron &middot; Versi 1.0.0</span>
                <span class="sp-footer__tagline">Jual TBS Mudah, Pinjaman Transparan, Hasil Panen Terjamin.</span>
            </div>

            <div class="sp-footer__center">
                <span class="sp-status-dot" aria-hidden="true"></span>
                <span>Sistem normal &middot; {{ $patokanLabel }}</span>
            </div>

            <div class="sp-footer__right">
                <a href="{{ url('/panduan-admin') }}">Panduan Admin</a>
                @if (Route::has('admin.log.index'))
                    <a href="{{ route('admin.log.index') }}">Log Pemotongan</a>
                @else
                    <a href="{{ url('/admin/log-aktivitas') }}">Log Pemotongan</a>
                @endif
                <a href="{{ url('/bantuan-teknis') }}">Bantuan Teknis</a>
            </div>
        </footer>
    </div>

    <div class="sp-sidebar-backdrop" data-sidebar-backdrop></div>

    <script>
        (() => {
            const root = document.documentElement;
            const savedTheme = localStorage.getItem('sp_admin_theme');
            if (savedTheme === 'dark' || savedTheme === 'light') {
                root.setAttribute('data-theme', savedTheme);
            }

            document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    root.setAttribute('data-theme', next);
                    localStorage.setItem('sp_admin_theme', next);
                });
            });

            const sidebar = document.querySelector('.admin-sidebar, .sp-sidebar');
            const backdrop = document.querySelector('[data-sidebar-backdrop]');
            document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!sidebar) return;
                    if (window.innerWidth <= 991) {
                        const open = sidebar.classList.toggle('is-open');
                        backdrop?.classList.toggle('is-open', open);
                        btn.setAttribute('aria-expanded', String(open));
                    } else {
                        const collapsed = sidebar.classList.toggle('is-collapsed');
                        btn.setAttribute('aria-expanded', String(collapsed));
                    }
                });
            });
            backdrop?.addEventListener('click', () => {
                sidebar?.classList.remove('is-open');
                backdrop.classList.remove('is-open');
            });

            document.querySelectorAll('[data-dropdown]').forEach((wrap) => {
                const trigger = wrap.querySelector('[data-dropdown-trigger]');
                trigger?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = wrap.classList.toggle('is-open');
                    trigger.setAttribute('aria-expanded', String(isOpen));
                    document.querySelectorAll('[data-dropdown].is-open').forEach((other) => {
                        if (other !== wrap) other.classList.remove('is-open');
                    });
                });
            });

            document.addEventListener('click', () => {
                document.querySelectorAll('[data-dropdown].is-open').forEach((wrap) => {
                    wrap.classList.remove('is-open');
                });
            });

            document.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    const input = document.getElementById('spGlobalSearch');
                    if (input) {
                        e.preventDefault();
                        input.focus();
                        input.select();
                    }
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
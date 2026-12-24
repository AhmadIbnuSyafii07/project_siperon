<header class="pt-topbar" data-pt-topbar>
    <div class="pt-topbar__inner">
        <a href="{{ route('petani.dashboard') }}" class="pt-brand">
            <span class="pt-brand__mark">S</span>
            <span>SiPeron</span>
        </a>

        <button type="button" class="pt-burger" data-pt-nav-toggle aria-expanded="false" aria-label="Buka menu">
            &#9776;
        </button>

        <nav class="pt-nav" data-pt-nav aria-label="Navigasi Petani">
            <a href="{{ route('petani.dashboard') }}" class="pt-nav__link {{ request()->routeIs('petani.dashboard') ? 'is-active' : '' }}">
                Beranda
            </a>

            <div class="pt-dd" data-pt-dd>
                <button type="button" class="pt-nav__link" data-pt-dd-btn aria-expanded="false">
                    Kebun &amp; Jual <span class="pt-caret">&#9662;</span>
                </button>
                <div class="pt-dd__menu" role="menu">
                    <a href="{{ route('petani.kebun.index') }}" class="pt-dd__item is-locked" role="menuitem">Kebun Saya <em>Soon</em></a>
                    <a href="{{ route('petani.harga.index') }}" class="pt-dd__item is-locked" role="menuitem">Info Harga TBS <em>Soon</em></a>
                    <a href="{{ route('petani.booking.index') }}" class="pt-dd__item is-locked" role="menuitem">Booking Jual <em>Soon</em></a>
                    <a href="{{ route('petani.riwayat.index') }}" class="pt-dd__item is-locked" role="menuitem">Riwayat Penjualan <em>Soon</em></a>
                </div>
            </div>

            <div class="pt-dd" data-pt-dd>
                <button type="button" class="pt-nav__link" data-pt-dd-btn aria-expanded="false">
                    Pinjaman <span class="pt-caret">&#9662;</span>
                </button>
                <div class="pt-dd__menu" role="menu">
                    <a href="{{ route('petani.pinjaman.simulasi') }}" class="pt-dd__item is-locked" role="menuitem">Simulasi Pinjaman <em>Soon</em></a>
                    <a href="{{ route('petani.pinjaman.ajukan') }}" class="pt-dd__item is-locked" role="menuitem">Ajukan Pinjaman <em>Soon</em></a>
                    <a href="{{ route('petani.pinjaman.index') }}" class="pt-dd__item is-locked" role="menuitem">Pinjaman Saya <em>Soon</em></a>
                    <a href="{{ route('petani.pinjaman.cicilan') }}" class="pt-dd__item is-locked" role="menuitem">Potongan &amp; Cicilan <em>Soon</em></a>
                </div>
            </div>

            <div class="pt-dd" data-pt-dd>
                <button type="button" class="pt-nav__link" data-pt-dd-btn aria-expanded="false">
                    Kabar <span class="pt-caret">&#9662;</span>
                </button>
                <div class="pt-dd__menu" role="menu">
                    <a href="{{ route('petani.pengumuman.index') }}" class="pt-dd__item is-locked" role="menuitem">Pengumuman <em>Soon</em></a>
                    <a href="{{ route('petani.notifikasi.index') }}" class="pt-dd__item is-locked" role="menuitem">Notifikasi <em>Soon</em></a>
                </div>
            </div>

            <div class="pt-dd" data-pt-dd>
                <button type="button" class="pt-nav__link" data-pt-dd-btn aria-expanded="false">
                    Akun <span class="pt-caret">&#9662;</span>
                </button>
                <div class="pt-dd__menu pt-dd__menu--end" role="menu">
                    <a href="{{ route('petani.akun.index') }}" class="pt-dd__item is-locked" role="menuitem">Profil &amp; Kebun <em>Soon</em></a>
                    <div class="pt-dd__divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="pt-dd__item pt-dd__item--danger" role="menuitem">Keluar</button>
                    </form>
                </div>
            </div>
        </nav>
    </div>
</header>
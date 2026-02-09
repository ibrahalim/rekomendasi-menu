<nav class="navbar">
    <div class="nav-left">
        <div class="nav-brand">🍱 Sistem Rekomendasi Menu</div>
    </div>

    <ul class="nav-menu">
        <li>
            <a href="{{ route('dashboard.index') }}"
               class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('menu.index') }}"
               class="{{ request()->routeIs('menu.index') ? 'active' : '' }}">
                Data Menu
            </a>
        </li>

        <li>
            <a href="{{ route('transaksi.upload.form') }}"
               class="{{ request()->routeIs('transaksi.upload.form') ? 'active' : '' }}">
                Transaksi
            </a>
        </li>

        <li>
            <a href="{{ route('rekomendasi.index') }}"
               class="{{ request()->routeIs('rekomendasi.index') ? 'active' : '' }}">
                Rekomendasi
            </a>
        </li>

        <li>
            <a href="{{ route('rekomendasi.histori') }}"
               class="{{ request()->routeIs('rekomendasi.histori') ? 'active' : '' }}">
                Histori
            </a>
        </li>

        <li>
            <a href="{{ route('laporan.penjualan') }}"
               class="{{ request()->routeIs('laporan.penjualan') ? 'active' : '' }}">
                Laporan
            </a>
        </li>
    </ul>
</nav>

<style>
.navbar { display:flex; justify-content:space-between; background:#f4f4f4; padding:10px; }
.nav-menu { list-style:none; display:flex; gap:15px; margin:0; padding:0; }
.nav-menu li a { text-decoration:none; color:#333; padding:5px 10px; }
.nav-menu li a.active { background:#333; color:#fff; border-radius:5px; }
</style>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Rekomendasi Menu</title>


    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="nav-left">
        <div class="nav-brand">🍱 Sistem Rekomendasi Menu</div>
    </div>

    <ul class="nav-menu">
        <li>
            <a href="{{ route('dashboard.index') }}"
               class="{{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('menu.index') }}"
               class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">
                Data Menu
            </a>
        </li>

        <li>
            <a href="{{ route('transaksi.upload.form') }}"
               class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                Transaksi
            </a>
        </li>

        <li>
            <a href="{{ route('rekomendasi.index') }}"
               class="{{ request()->routeIs('rekomendasi.*') ? 'active' : '' }}">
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
               class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                Laporan
            </a>
        </li>
    </ul>
</nav>

<hr>

<div class="container">
    @yield('content')
</div>

@stack('scripts')

</body>
</html>

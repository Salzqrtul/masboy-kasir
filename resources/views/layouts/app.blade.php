@php
    $u = auth()->user();
    $admin = $u && $u->role === 'admin';
    $staff = $u && in_array($u->role, ['admin', 'kasir']);
    $aktif = fn (...$r) => request()->routeIs(...$r) ? 'active' : '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masboy') · Martabak Mini Masboy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&family=Poppins:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="nav">
    <a class="nav-logo" href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="Mas Boy"></a>

    @if ($staff)
        <a class="nav-item {{ $aktif('beranda') }}" href="{{ route('beranda') }}">Beranda</a>
        <a class="nav-item {{ $aktif('kasir.*') }}" href="{{ route('kasir.index') }}">Kasir</a>
        <div class="nav-item dd {{ $aktif('transaksi.*') }}">Transaksi&nbsp;<small>▾</small>
            <div class="dd-menu">
                <a href="{{ route('transaksi.index') }}">Riwayat Transaksi</a>
                <a href="{{ route('kasir.index') }}">+ Transaksi Baru</a>
            </div>
        </div>
        @if ($admin)
            <div class="nav-item dd {{ $aktif('menus.*', 'customers.*', 'users.*') }}">Data Master&nbsp;<small>▾</small>
                <div class="dd-menu">
                    <a href="{{ route('menus.index') }}">Kelola Menu</a>
                    <a href="{{ route('customers.index') }}">Kelola Customer</a>
                    <a href="{{ route('users.index') }}">Kelola User</a>
                </div>
            </div>
        @endif
        <div class="nav-item dd {{ $aktif('rewards.*', 'poin.*') }}">Loyalty&nbsp;<small>▾</small>
            <div class="dd-menu">
                <a href="{{ route('rewards.index') }}">Reward &amp; Loyalty</a>
                <a href="{{ route('poin.index') }}">Tambah Poin Customer</a>
            </div>
        </div>
        @if ($admin)
            <a class="nav-item {{ $aktif('penjualan.*') }}" href="{{ route('penjualan.index') }}">Penjualan</a>
        @endif
    @elseif ($u)
        <a class="nav-item {{ $aktif('customer.poin') }}" href="{{ route('customer.poin') }}">Poin Saya</a>
        <a class="nav-item {{ $aktif('customer.katalog') }}" href="{{ route('customer.katalog') }}">Katalog Menu</a>
    @endif

    @if ($u)
        <div class="nav-right">
            {{ $u->name }} ·
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
        </div>
    @endif
</header>

<main class="page">
    @if (session('ok'))<div class="flash ok">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="flash err">{{ $errors->first() }}</div>@endif

    @yield('content')
</main>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>

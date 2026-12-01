<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-white text-ink">
@if (auth()->user()?->isAdmin())
    <div class="lg:flex">
        <aside class="bg-ink text-white lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:shrink-0">
            <div class="flex items-center gap-2 px-5 py-4">
                <span class="rounded-sm bg-brand px-2 py-1 text-[11px] font-bold uppercase tracking-wider">Admin</span>
                <span class="text-sm font-bold">Tanah Asri Residence</span>
            </div>
            <nav class="flex gap-1 overflow-x-auto px-3 pb-3 text-sm lg:flex-col lg:flex-1 lg:overflow-visible">
                <a href="{{ route('admin.dashboard') }}" class="ui-admin-nav @if (request()->routeIs('admin.dashboard')) ui-admin-nav-active @endif">Dashboard</a>
                <a href="{{ route('admin.kavlings.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.kavlings.*')) ui-admin-nav-active @endif">Kavling</a>
                <a href="{{ route('admin.opsi.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.opsi.*')) ui-admin-nav-active @endif">Opsi DP &amp; Tenor</a>
                <a href="{{ route('admin.pemesanan.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.pemesanan.*')) ui-admin-nav-active @endif">Pesanan</a>
                <a href="{{ route('admin.tunggakan.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.tunggakan.*')) ui-admin-nav-active @endif">Tunggakan</a>
                <a href="{{ route('admin.verifikasi.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.verifikasi.*')) ui-admin-nav-active @endif">Verifikasi</a>
                <a href="{{ route('admin.laporan.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.laporan.*')) ui-admin-nav-active @endif">Laporan</a>
                <a href="{{ route('admin.log.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.log.*')) ui-admin-nav-active @endif">Log Aktivitas</a>
                <a href="{{ route('admin.pengaturan.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.pengaturan.*')) ui-admin-nav-active @endif">Pengaturan Denda</a>
                <a href="{{ route('admin.pengguna.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.pengguna.*')) ui-admin-nav-active @endif">Pengguna</a>

                <form method="POST" action="{{ route('logout') }}" class="mt-auto w-full">
                    @csrf
                    <button type="submit" class="ui-admin-nav w-full text-left">Keluar</button>
                </form>
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="flex items-center justify-between gap-4 border-b border-line bg-white px-6 py-4">
                <p class="text-sm font-semibold">Panel Admin</p>
            </header>

            <main class="mx-auto w-full max-w-7xl px-6 py-10">
                <x-alerts />
                @yield('content')
            </main>
        </div>
    </div>
@else
    <header class="flex h-20 w-full items-center gap-6 bg-brand px-6 sm:px-16">
        <a href="{{ route('pembeli.kavlings.index') }}" class="flex-1 text-[20px] leading-[29px] font-bold text-white sm:text-[24px]">Tanah Asri Residence</a>
        <nav class="flex flex-wrap items-center gap-4 text-[15px] text-white sm:text-base">
            <a href="{{ route('pembeli.kavlings.index') }}" class="@if (request()->routeIs('pembeli.kavlings.*')) font-bold @endif">Denah Kavling</a>
            @auth
                <a href="{{ route('pembeli.pemesanan.index') }}" class="@if (request()->routeIs('pembeli.pemesanan.*')) font-bold @endif">Pesanan Saya</a>
                <a href="{{ route('pembeli.pengaturan.index') }}" class="@if (request()->routeIs('pembeli.pengaturan.*')) font-bold @endif">Pengaturan</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </nav>
    </header>

    <main class="mx-auto w-full max-w-6xl px-6 py-10">
        <x-alerts />
        @yield('content')
    </main>
@endif
</body>
</html>

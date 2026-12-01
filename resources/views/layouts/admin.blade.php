<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') — Tanah Asri Residence</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-100 text-ink">
    <div class="lg:flex">
        <aside class="bg-ink text-white lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:shrink-0">
            <div class="flex items-center gap-2 px-5 py-4">
                <span class="rounded-sm bg-brand px-2 py-1 text-[11px] font-bold uppercase tracking-wider">Admin</span>
                <span class="text-sm font-bold">Tanah Asri Residence</span>
            </div>
            <nav class="flex gap-1 overflow-x-auto px-3 pb-3 text-sm lg:flex-col lg:overflow-visible">
                <a href="{{ route('admin.dashboard') }}" class="ui-admin-nav @if (request()->routeIs('admin.dashboard')) ui-admin-nav-active @endif">Dashboard</a>
                <a href="{{ route('admin.kavlings.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.kavlings.*')) ui-admin-nav-active @endif">Kavling</a>
                <a href="{{ route('admin.opsi.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.opsi.*')) ui-admin-nav-active @endif">Opsi DP &amp; Tenor</a>
                <a href="{{ route('admin.pemesanan.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.pemesanan.*')) ui-admin-nav-active @endif">Pesanan</a>
                <a href="{{ route('admin.verifikasi.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.verifikasi.*')) ui-admin-nav-active @endif">Verifikasi</a>
                <a href="{{ route('admin.laporan.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.laporan.*')) ui-admin-nav-active @endif">Laporan</a>
                <a href="{{ route('admin.log.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.log.*')) ui-admin-nav-active @endif">Log Aktivitas</a>
                <a href="{{ route('admin.pengguna.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.pengguna.*')) ui-admin-nav-active @endif">Pengguna</a>
                <a href="{{ route('admin.pengaturan.index') }}" class="ui-admin-nav @if (request()->routeIs('admin.pengaturan.*')) ui-admin-nav-active @endif">Pengaturan</a>
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="flex items-center justify-between gap-4 border-b border-line bg-white px-6 py-4">
                <p class="text-sm font-semibold">Panel Admin</p>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('kavlings.index') }}" class="ui-link">Lihat situs</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="ui-link">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl px-6 py-10">
                <x-alerts />

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

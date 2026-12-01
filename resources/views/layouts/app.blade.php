<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-white text-ink">
    <header class="flex h-20 w-full items-center gap-6 bg-brand px-6 sm:px-16">
        <a href="{{ route('kavlings.index') }}" class="flex-1 text-[20px] leading-[29px] font-bold text-white sm:text-[24px]">Tanah Asri Residence</a>
        <nav class="flex flex-wrap items-center gap-4 text-[15px] text-white sm:text-base">
            <a href="{{ route('kavlings.index') }}" class="@if (request()->routeIs('kavlings.*')) font-bold @endif">Denah</a>
            @auth
                <a href="{{ route('pemesanan.index') }}" class="@if (request()->routeIs('pemesanan.*')) font-bold @endif">Pesanan Saya</a>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Panel Admin</a>
                @endif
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
</body>
</html>

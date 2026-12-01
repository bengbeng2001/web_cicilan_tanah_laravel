<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-white text-ink ui-checkerboard">
    <header class="flex h-20 w-full flex-wrap items-center gap-4 bg-brand px-6 sm:gap-8 sm:px-16">
        <a href="{{ route('kavlings.index') }}" class="flex-1 text-[20px] leading-[29px] font-bold text-white sm:text-[24px]">Tanah Asri Residence</a>
        <a href="{{ route('login') }}" class="text-[20px] leading-[29px] text-white sm:text-[24px] @if (request()->routeIs('login')) font-bold @else font-normal @endif">Masuk</a>
        <a href="{{ route('register') }}" class="text-[20px] leading-[29px] text-white sm:text-[24px] @if (request()->routeIs('register')) font-bold @else font-normal @endif">Daftar</a>
    </header>

    <main class="flex flex-1 flex-col items-center justify-center gap-8 px-6 py-[52px] pb-16 sm:px-16">
        <div class="ui-card flex w-full max-w-[640px] flex-col gap-8 bg-white p-6 sm:p-10">
            @if ($errors->any())
                <div role="alert" class="ui-card border-red-300 bg-red-50 p-3 text-sm text-red-800">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="ui-card border-emerald-300 bg-emerald-50 p-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>

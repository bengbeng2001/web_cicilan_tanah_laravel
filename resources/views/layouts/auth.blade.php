<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-white text-ink">
    <main class="mx-auto grid min-h-screen w-full max-w-6xl items-center gap-8 px-6 py-10 lg:grid-cols-5 lg:gap-12">
        <section class="rounded-md bg-brand p-6 text-white sm:p-10 lg:col-span-3">
            <a href="{{ route('kavlings.index') }}" class="text-sm font-bold tracking-wider uppercase text-white/70">Tanah Asri Residence</a>
            <h1 class="mt-4 text-[28px] leading-tight font-bold">Selamat Datang di Tanah Asri Residence</h1>
            <p class="mt-3 text-sm text-white/80">Hai! Silakan cek informasi berikut, ya...</p>
            <ul class="mt-6 list-inside list-disc space-y-3 text-sm text-white/80">
                <li>Kavling dapat dibeli <strong class="font-bold text-white">tunai</strong> atau <strong class="font-bold text-white">dicicil</strong> dengan DP 10–50% dan tenor 12, 24, atau 36 bulan.</li>
                <li>Harga dikunci saat pesanan dibuat. Keterlambatan pembayaran dikenakan denda <strong class="font-bold text-white">0,1% per minggu</strong>, maksimal 5%.</li>
                <li>Unggah bukti transfer, lalu admin memverifikasi dan menerbitkan <strong class="font-bold text-white">kwitansi PDF</strong>.</li>
            </ul>
            <p class="mt-8 text-xs text-white/60">© {{ date('Y') }} Tanah Asri Residence</p>
        </section>

        <section class="ui-card p-6 sm:p-8 lg:col-span-2">
            <header class="border-b border-line pb-4 text-center text-sm font-bold">@yield('panel-title', 'Izinkan sistem mengidentifikasi Anda')</header>

            <div class="mt-6 flex flex-col gap-6">
                @if ($errors->any())
                    <div role="alert" class="rounded-md border border-red-300 bg-red-50 p-3 text-sm text-red-800">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="rounded-md border border-emerald-300 bg-emerald-50 p-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </div>

            <p class="mt-6 text-center text-sm text-muted">
                @if (request()->routeIs('login'))
                    Belum punya akun? <a class="ui-link" href="{{ route('register') }}">Daftar</a>
                @else
                    Sudah punya akun? <a class="ui-link" href="{{ route('login') }}">Masuk</a>
                @endif
                · <a class="ui-link" href="{{ route('kavlings.index') }}">Lihat denah</a>
            </p>
        </section>
    </main>
</body>
</html>

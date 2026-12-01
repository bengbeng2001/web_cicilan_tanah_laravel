@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
<h1 class="ui-title">Daftar Akun</h1>

<form method="POST" action="{{ route('register') }}" class="flex w-full max-w-[640px] flex-col gap-5">
    @csrf
    <label class="flex flex-col gap-1">
        <span class="text-[24px] leading-[29px] text-ink">Nama lengkap</span>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Budi Santoso" autocomplete="name" required
            class="h-14 w-full rounded-md border-[1.5px] border-line bg-white px-3 text-[24px] leading-[29px] text-ink placeholder:text-muted">
    </label>
    <label class="flex flex-col gap-1">
        <span class="text-[24px] leading-[29px] text-ink">Email</span>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required
            class="h-14 w-full rounded-md border-[1.5px] border-line bg-white px-3 text-[24px] leading-[29px] text-ink placeholder:text-muted">
    </label>
    <label class="flex flex-col gap-1">
        <span class="text-[24px] leading-[29px] text-ink">Nomor HP</span>
        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812 3456 7890" autocomplete="tel" required
            class="h-14 w-full rounded-md border-[1.5px] border-line bg-white px-3 text-[24px] leading-[29px] text-ink placeholder:text-muted">
    </label>
    <label class="flex flex-col gap-1">
        <span class="text-[24px] leading-[29px] text-ink">Password</span>
        <input type="password" name="password" placeholder="********" autocomplete="new-password" required
            class="h-14 w-full rounded-md border-[1.5px] border-line bg-white px-3 text-[24px] leading-[29px] text-ink placeholder:text-muted">
    </label>
    <button type="submit"
        class="h-16 w-full rounded-md border-[1.5px] border-line bg-brand text-[24px] leading-[29px] font-bold text-white">Daftar</button>
</form>
@endsection

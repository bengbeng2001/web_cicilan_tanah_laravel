@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<form method="POST" action="{{ route('login') }}" class="flex w-full flex-col gap-5">
    @csrf
    <label class="ui-label"><span>Email</span>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus class="ui-input">
    </label>
    <label class="ui-label"><span>Kata Sandi</span>
        <p class="text-xs text-muted">Kata sandi minimal 8 karakter. Ubah kata sandi setelah Anda masuk.</p>
        <input type="password" name="password" placeholder="********" autocomplete="current-password" required class="ui-input">
    </label>
    <button type="submit" class="ui-btn w-full">Masuk</button>
    <p class="text-right text-sm"><a class="ui-link" href="{{ route('password.request') }}">Lupa kata sandi?</a></p>
</form>
@endsection

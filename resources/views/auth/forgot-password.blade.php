@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('panel-title', 'Lupa Kata Sandi')

@section('content')
<p class="text-sm text-muted">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>

<form method="POST" action="{{ route('password.email') }}" class="flex w-full flex-col gap-5">
    @csrf
    <label class="ui-label"><span>Email</span>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus class="ui-input">
    </label>
    <button type="submit" class="ui-btn w-full">Kirim Tautan Reset</button>
</form>
@endsection

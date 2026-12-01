@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('panel-title', 'Daftar Akun')

@section('content')
<form method="POST" action="{{ route('register') }}" class="flex w-full flex-col gap-5">
    @csrf
    <label class="ui-label"><span>Nama lengkap</span>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Budi Santoso" autocomplete="name" required class="ui-input">
    </label>
    <label class="ui-label"><span>Email</span>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required class="ui-input">
    </label>
    <label class="ui-label"><span>Nomor HP</span>
        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812 3456 7890" autocomplete="tel" required class="ui-input">
    </label>
    <label class="ui-label"><span>Kata Sandi</span>
        <input type="password" name="password" placeholder="********" autocomplete="new-password" required class="ui-input">
    </label>
    <button type="submit" class="ui-btn w-full">Daftar</button>
</form>
@endsection

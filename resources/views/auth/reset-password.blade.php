@extends('layouts.auth')

@section('title', 'Kata Sandi Baru')

@section('panel-title', 'Kata Sandi Baru')

@section('content')
<form method="POST" action="{{ route('password.update') }}" class="flex w-full flex-col gap-5">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <label class="ui-label"><span>Email</span>
        <input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required class="ui-input">
    </label>
    <label class="ui-label"><span>Kata Sandi Baru</span>
        <input type="password" name="password" placeholder="********" autocomplete="new-password" required class="ui-input">
    </label>
    <label class="ui-label"><span>Ulangi Kata Sandi</span>
        <input type="password" name="password_confirmation" placeholder="********" autocomplete="new-password" required class="ui-input">
    </label>
    <button type="submit" class="ui-btn w-full">Simpan Kata Sandi</button>
</form>
@endsection

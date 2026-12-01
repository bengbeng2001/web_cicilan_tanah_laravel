@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<h1 class="ui-title">Pengaturan</h1>
<p class="ui-subtitle mt-1">Ubah data diri akun Anda.</p>

<div class="ui-card mt-6 max-w-2xl p-6">
    <form method="POST" action="{{ route('pembeli.pengaturan.update') }}" class="grid gap-5">
        @csrf
        @method('PUT')

        <label class="ui-label"><span>Nama</span>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="ui-input">
        </label>

        <label class="ui-label"><span>Email</span>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="ui-input">
        </label>

        <label class="ui-label"><span>No. HP</span>
            <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="ui-input">
        </label>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="ui-btn">Simpan perubahan</button>
            <button type="reset" class="ui-btn-outline">Batalkan perubahan</button>
        </div>
    </form>
</div>
@endsection

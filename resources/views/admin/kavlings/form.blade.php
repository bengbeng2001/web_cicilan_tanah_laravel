@extends('layouts.admin')

@section('title', $kavling->exists ? 'Ubah Kavling' : 'Tambah Kavling')

@section('content')
<h1 class="ui-title">{{ $kavling->exists ? 'Ubah Kavling' : 'Tambah Kavling' }}</h1>

<form method="POST" action="{{ $kavling->exists ? route('admin.kavlings.update', $kavling) : route('admin.kavlings.store') }}"
    class="ui-card mt-6 grid max-w-2xl gap-4 p-6 sm:grid-cols-2">
    @csrf
    @if ($kavling->exists)
        @method('PUT')
    @endif

    <label class="ui-label"><span>Kode</span>
        <input name="kode" value="{{ old('kode', $kavling->kode) }}" required class="ui-input">
    </label>
    <label class="ui-label"><span>Blok</span>
        <input name="blok" value="{{ old('blok', $kavling->blok) }}" required class="ui-input">
    </label>
    <label class="ui-label"><span>Nomor</span>
        <input name="nomor" value="{{ old('nomor', $kavling->nomor) }}" required class="ui-input">
    </label>
    <label class="ui-label"><span>Luas (m²)</span>
        <input type="number" step="0.01" min="1" name="luas_m2" value="{{ old('luas_m2', $kavling->luas_m2) }}" required class="ui-input">
    </label>
    <label class="ui-label sm:col-span-2"><span>Harga (Rp)</span>
        <input type="number" min="1" name="harga" value="{{ old('harga', $kavling->harga) }}" required class="ui-input">
    </label>
    <label class="ui-label sm:col-span-2"><span>Keterangan</span>
        <textarea name="keterangan" rows="2" class="ui-input h-auto py-2">{{ old('keterangan', $kavling->keterangan) }}</textarea>
    </label>
    <label class="flex items-center gap-2 text-sm sm:col-span-2">
        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $kavling->exists ? $kavling->aktif : true))> Aktif ditampilkan
    </label>

    <div class="flex gap-3 sm:col-span-2">
        <button type="submit" class="ui-btn">Simpan</button>
        <a href="{{ route('admin.kavlings.index') }}" class="ui-btn-outline">Batal</a>
    </div>
</form>
@endsection

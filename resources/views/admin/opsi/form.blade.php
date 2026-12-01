@extends('layouts.admin')

@section('title', $opsi->exists ? 'Ubah Opsi' : 'Tambah Opsi')

@section('content')
<h1 class="ui-title">{{ $opsi->exists ? 'Ubah Opsi' : 'Tambah Opsi' }}</h1>

<form method="POST" action="{{ $opsi->exists ? route('admin.opsi.update', $opsi) : route('admin.opsi.store') }}"
    class="ui-card mt-6 grid max-w-xl gap-4 p-6">
    @csrf
    @if ($opsi->exists)
        @method('PUT')
    @endif

    <label class="ui-label"><span>Kavling (kosongkan untuk semua)</span>
        <select name="kavling_id" class="ui-input">
            <option value="">Semua kavling</option>
            @foreach ($kavlings as $kavling)
                <option value="{{ $kavling->id }}" @selected(old('kavling_id', $opsi->kavling_id) == $kavling->id)>{{ $kavling->kode }}</option>
            @endforeach
        </select>
    </label>
    <label class="ui-label"><span>DP (%)</span>
        <input type="number" name="dp_persen" min="1" max="100" value="{{ old('dp_persen', $opsi->dp_persen) }}" required class="ui-input">
    </label>
    <label class="ui-label"><span>Tenor (bulan)</span>
        <input type="number" name="tenor_bulan" min="1" max="360" value="{{ old('tenor_bulan', $opsi->tenor_bulan) }}" required class="ui-input">
    </label>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $opsi->exists ? $opsi->aktif : true))> Aktif
    </label>

    <div class="flex gap-3">
        <button type="submit" class="ui-btn">Simpan</button>
        <a href="{{ route('admin.opsi.index') }}" class="ui-btn-outline">Batal</a>
    </div>
</form>
@endsection

@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<h1 class="ui-title">Pengaturan Denda</h1>

<form method="POST" action="{{ route('admin.pengaturan.update') }}" class="ui-card mt-6 grid max-w-2xl gap-4 p-6 sm:grid-cols-2">
    @csrf @method('PUT')

    <label class="ui-label"><span>Denda per minggu (%)</span>
        <input type="number" step="0.01" min="0" name="denda_persen_per_minggu"
            value="{{ old('denda_persen_per_minggu', $pengaturan->get('denda_persen_per_minggu', '0.1')) }}" required class="ui-input">
    </label>
    <label class="ui-label"><span>Maksimal denda (%)</span>
        <input type="number" step="0.01" min="0" max="100" name="denda_maks_persen"
            value="{{ old('denda_maks_persen', $pengaturan->get('denda_maks_persen', '5')) }}" required class="ui-input">
    </label>
    <label class="ui-label"><span>Masa tenggang (hari)</span>
        <input type="number" min="0" name="masa_tenggang_hari"
            value="{{ old('masa_tenggang_hari', $pengaturan->get('masa_tenggang_hari', '0')) }}" required class="ui-input">
    </label>
    <label class="ui-label"><span>Batas bayar pesanan (hari)</span>
        <input type="number" min="0" name="batas_bayar_pesanan_hari"
            value="{{ old('batas_bayar_pesanan_hari', $pengaturan->get('batas_bayar_pesanan_hari', '3')) }}" required class="ui-input">
    </label>
    <label class="ui-label sm:col-span-2"><span>Rekening tujuan</span>
        <input name="rekening" value="{{ old('rekening', $pengaturan->get('rekening', 'BCA 1234567890 a.n. PT Tanah Sejahtera')) }}" required class="ui-input">
    </label>

    <p class="text-xs text-muted sm:col-span-2">Perubahan persentase berlaku untuk perhitungan berikutnya; kwitansi yang sudah terbit tidak berubah.</p>

    <button type="submit" class="ui-btn sm:col-span-2">Simpan Pengaturan</button>
</form>
@endsection

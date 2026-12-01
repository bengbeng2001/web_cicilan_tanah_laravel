@extends('layouts.app')

@section('title', 'Unggah Bukti Pembayaran')

@section('content')
<a href="{{ route('pembeli.pemesanan.show', $tagihan->pemesanan_id) }}" class="ui-link text-sm">Kembali ke pesanan</a>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div class="ui-card p-6">
        <h1 class="ui-title">Bayar {{ $tagihan->jenis }}</h1>
        <dl class="mt-4 divide-y divide-line text-sm">
            <div class="flex justify-between py-2"><dt class="text-muted">Kavling</dt><dd>{{ $tagihan->pemesanan->kavling->kode }}</dd></div>
            <div class="flex justify-between py-2"><dt class="text-muted">Jatuh tempo</dt><dd>{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</dd></div>
            <div class="flex justify-between py-2"><dt class="text-muted">Pokok</dt><dd><x-rupiah :value="$tagihan->nominal" /></dd></div>
            <div class="flex justify-between py-2"><dt class="text-muted">Denda</dt><dd><x-rupiah :value="$denda" /></dd></div>
            <div class="flex justify-between py-2 font-bold"><dt>Total</dt><dd><x-rupiah :value="$tagihan->nominal + $denda" /></dd></div>
        </dl>
        <p class="mt-4 rounded-md border border-line bg-slate-50 p-3 text-sm">Transfer ke: <strong>{{ $rekening }}</strong></p>
    </div>

    <form method="POST" action="{{ route('pembeli.pembayaran.store', $tagihan) }}" enctype="multipart/form-data"
        class="ui-card p-6">
        @csrf
        <h2 class="text-lg font-bold">Unggah Bukti Transfer</h2>
        <label class="ui-label mt-4">
            <span>File bukti (JPG, PNG, PDF · maks. 2 MB)</span>
            <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required
                class="ui-input py-2">
        </label>
        <p class="mt-2 text-xs text-muted">Denda dihitung sampai tanggal unggah dan dikunci setelah itu.</p>
        <button type="submit" class="ui-btn mt-5 w-full">Kirim Bukti</button>
    </form>
</div>
@endsection

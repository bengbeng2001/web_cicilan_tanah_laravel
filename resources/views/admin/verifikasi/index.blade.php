@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<h1 class="ui-title">Verifikasi Pembayaran</h1>

<div class="mt-6 space-y-4">
    @forelse ($pembayaran as $bukti)
        <div class="ui-card p-5">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="text-sm">
                    <p class="font-bold">{{ $bukti->tagihan->pemesanan->user->name }} · {{ $bukti->tagihan->pemesanan->kavling->kode }}</p>
                    <p class="mt-1 capitalize text-muted">{{ $bukti->tagihan->jenis }} {{ $bukti->tagihan->jenis === 'angsuran' ? 'ke-'.$bukti->tagihan->urutan : '' }} · diunggah {{ $bukti->tgl_upload->format('d/m/Y H:i') }}</p>
                    <p class="mt-1">Pokok <x-rupiah :value="$bukti->nominal_pokok" /> · Denda <x-rupiah :value="$bukti->denda" /> · Total <strong><x-rupiah :value="$bukti->total" /></strong></p>
                </div>
                <a href="{{ route('admin.pembayaran.bukti', $bukti) }}" target="_blank" class="ui-link text-sm">Lihat bukti</a>
            </div>

            <div class="mt-4 flex flex-wrap items-end gap-4 border-t border-line pt-4">
                <form method="POST" action="{{ route('admin.verifikasi.update', $bukti) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="setuju" value="1">
                    <button type="submit" class="ui-btn">Verifikasi</button>
                </form>
                <form method="POST" action="{{ route('admin.verifikasi.update', $bukti) }}" class="flex flex-wrap items-end gap-2">
                    @csrf @method('PUT')
                    <input type="hidden" name="setuju" value="0">
                    <label class="text-xs font-medium">Alasan penolakan
                        <input name="alasan" required class="ui-input mt-1 w-56">
                    </label>
                    <button type="submit" class="ui-btn-outline border-rose-300 text-rose-700">Tolak</button>
                </form>
            </div>
        </div>
    @empty
        <p class="ui-card p-6 text-sm text-muted">Tidak ada bukti menunggu verifikasi.</p>
    @endforelse
</div>
@endsection


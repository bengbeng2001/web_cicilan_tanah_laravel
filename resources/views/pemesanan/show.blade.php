@extends('layouts.app')

@section('title', 'Pesanan '.$pemesanan->kode)

@section('content')
<a href="{{ route('pembeli.pemesanan.index') }}" class="ui-link text-sm">Kembali ke pesanan</a>

<h1 class="ui-title mt-4">Pesanan {{ $pemesanan->kode }}</h1>

<div class="mt-4 grid gap-4 sm:grid-cols-3">
    <div class="ui-card p-4">
        <p class="text-sm text-muted">Kode pesanan</p><p class="font-bold">{{ $pemesanan->kode }}</p>
    </div>
    <div class="ui-card p-4">
        <p class="text-sm text-muted">Kavling</p><p class="font-bold">{{ $pemesanan->kavling->kode }}</p>
    </div>
    <div class="ui-card p-4">
        <p class="text-sm text-muted">Status</p><p class="font-bold">{{ str_replace('_', ' ', $pemesanan->status) }}</p>
    </div>
</div>

<div class="ui-card mt-4 p-4 text-sm">
    <p>Harga dikunci: <x-rupiah :value="$pemesanan->harga_terkunci" /></p>
    @if ($pemesanan->metode === 'cicil')
        <p class="mt-1">DP {{ $pemesanan->dp_persen }}% · Tenor {{ $pemesanan->tenor_bulan }} bulan · Angsuran <x-rupiah :value="$pemesanan->nominal_angsuran" /></p>
    @endif
</div>

@if ($pemesanan->status === 'dibatalkan')
    <div class="ui-card mt-4 border-rose-300 bg-rose-50 p-4 text-sm text-rose-800">
        Pesanan dibatalkan: {{ $pemesanan->alasan_batal ?? 'tanpa alasan' }}
    </div>
@endif

@if ($pemesanan->dapatDibatalkan())
    <div class="ui-card mt-4 p-4 text-sm">
        <h2 class="font-bold">Batalkan pesanan</h2>
        <p class="mt-1 text-muted">Belum ada pembayaran terverifikasi. Pembatalan akan melepas kavling kembali ke tersedia.</p>
        <form method="POST" action="{{ route('pembeli.pemesanan.batalkan', $pemesanan) }}" class="mt-3 flex flex-wrap items-end gap-2">
            @csrf
            @method('PUT')
            <label class="ui-label w-64"><span>Alasan (opsional)</span>
                <input type="text" name="alasan" class="ui-input">
            </label>
            <button type="submit" class="ui-btn-outline border-rose-300 text-rose-700">Batalkan pesanan</button>
        </form>
    </div>
@endif

<h2 class="mt-8 text-lg font-bold">Jadwal Tagihan</h2>
<div class="ui-card mt-3 overflow-x-auto">
    <table class="ui-table">
        <thead class="bg-slate-50">
            <tr><th class="ui-th">Tagihan</th><th class="ui-th">Jatuh tempo</th><th class="ui-th">Nominal</th><th class="ui-th">Denda</th><th class="ui-th">Status</th><th class="ui-th">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @foreach ($pemesanan->tagihan as $tagihan)
                @php
                    $bukti = $tagihan->pembayaran->first();
                @endphp
                <tr>
                    <td class="ui-td capitalize">
                        {{ $tagihan->jenis }}@if ($tagihan->jenis === 'angsuran') ke-{{ $tagihan->urutan }}@endif
                    </td>
                    <td class="ui-td">{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</td>
                    <td class="ui-td"><x-rupiah :value="$tagihan->nominal" /></td>
                    <td class="ui-td"><x-rupiah :value="$bukti?->denda ?? $tagihan->denda_berjalan" /></td>
                    <td class="ui-td">
                        @php
                            $terlambat = $tagihan->status === 'belum_bayar' && $tagihan->jatuh_tempo->lt(today());
                            $segera = $tagihan->status === 'belum_bayar' && ! $terlambat && $tagihan->jatuh_tempo->lte(today()->addDays(7));
                        @endphp
                        @if ($bukti?->status === 'ditolak')
                            <span class="text-rose-700">ditolak</span>
                        @else
                            {{ str_replace('_', ' ', $tagihan->status) }}
                        @endif
                        @if ($terlambat)
                            <span class="ml-1 rounded-sm bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-700">Terlambat</span>
                        @elseif ($segera)
                            <span class="ml-1 rounded-sm bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-900">Segera jatuh tempo</span>
                        @endif
                    </td>
                    <td class="ui-td">
                        @if ($pemesanan->status === 'dibatalkan')
                            <span class="text-muted">—</span>
                        @elseif ($tagihan->status === 'belum_bayar' || $bukti?->status === 'ditolak')
                            <a class="ui-link" href="{{ route('pembeli.pembayaran.create', $tagihan) }}">
                                {{ $bukti ? 'Unggah ulang' : 'Bayar' }}
                            </a>
                            @if ($bukti?->alasan_tolak)
                                <p class="mt-1 text-xs text-rose-700">Alasan: {{ $bukti->alasan_tolak }}</p>
                            @endif
                        @elseif ($bukti?->status === 'terverifikasi')
                            <a class="ui-link" href="{{ route('pembeli.kwitansi.download', $bukti) }}">Kwitansi</a>
                        @else
                            <span class="text-muted">Menunggu verifikasi</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

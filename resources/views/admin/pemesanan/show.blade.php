@extends('layouts.app')

@section('title', 'Pesanan '.$pemesanan->kode)

@section('content')
<a href="{{ route('admin.pemesanan.index') }}" class="ui-link text-sm">Kembali ke pesanan</a>

<h1 class="ui-title mt-4">Pesanan {{ $pemesanan->kode }}</h1>

<div class="mt-4 grid gap-4 sm:grid-cols-3">
    <div class="ui-card p-4">
        <p class="text-sm text-muted">Pembeli</p><p class="font-bold">{{ $pemesanan->user->name }}</p>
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
    @if ($pemesanan->alasan_batal && $pemesanan->status === 'dibatalkan')
        <p class="mt-1 text-rose-800">Alasan batal: {{ $pemesanan->alasan_batal }}</p>
    @endif
</div>

<div class="ui-card mt-4 overflow-x-auto">
    <table class="ui-table">
        <thead class="bg-slate-50">
            <tr><th class="ui-th">Jenis</th><th class="ui-th">Jatuh tempo</th><th class="ui-th">Pokok</th><th class="ui-th">Denda</th><th class="ui-th">Status</th><th class="ui-th">Bukti</th><th class="ui-th">Kwitansi</th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @forelse ($pemesanan->tagihan as $tagihan)
                @php $bukti = $tagihan->pembayaran->first(); @endphp
                <tr>
                    <td class="ui-td capitalize">{{ $tagihan->jenis }}</td>
                    <td class="ui-td">{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</td>
                    <td class="ui-td"><x-rupiah :value="$tagihan->nominal" /></td>
                    <td class="ui-td"><x-rupiah :value="$tagihan->denda_berjalan" /></td>
                    <td class="ui-td">{{ str_replace('_', ' ', $tagihan->status) }}</td>
                    <td class="ui-td">
                        @if ($bukti)
                            <a class="ui-link" href="{{ route('admin.pembayaran.bukti', $bukti) }}">Lihat</a>
                        @else
                            —
                        @endif
                    </td>
                    <td class="ui-td">
                        @if ($bukti?->no_kwitansi)
                            <a class="ui-link" href="{{ route('admin.kwitansi.download', $bukti) }}">{{ $bukti->no_kwitansi }}</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="ui-td text-muted">Tidak ada tagihan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

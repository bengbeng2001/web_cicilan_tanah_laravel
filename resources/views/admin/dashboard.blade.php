@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h1 class="ui-title">Dashboard Admin</h1>
<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Kavling tersedia</p>
        <p class="mt-2 text-3xl font-bold">{{ $tersedia }}</p>
    </div>
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Bukti menunggu</p>
        <p class="mt-2 text-3xl font-bold">{{ $menunggu }}</p>
        <a href="{{ route('admin.verifikasi.index') }}" class="ui-link text-sm">Verifikasi</a>
    </div>
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Angsuran terlambat</p>
        <p class="mt-2 text-3xl font-bold">{{ $terlambat->count() }}</p>
    </div>
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Total denda berjalan</p>
        <p class="mt-2 text-2xl font-bold"><x-rupiah :value="$totalDenda" /></p>
    </div>
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Pesanan aktif</p>
        <p class="mt-2 text-3xl font-bold">{{ $pesananAktif }}</p>
    </div>
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Pemasukan bulan ini</p>
        <p class="mt-2 text-2xl font-bold"><x-rupiah :value="$pemasukanBulanIni" /></p>
        <a href="{{ route('admin.laporan.index') }}" class="ui-link text-sm">Lihat laporan</a>
    </div>
</div>

<h2 class="mt-8 text-lg font-bold">Tunggakan</h2>
<div class="ui-card mt-3 overflow-x-auto">
    <table class="ui-tunggakan">
        <thead>
            <tr>
                <th>Pembeli</th>
                <th>Kavling</th>
                <th>Tagihan</th>
                <th>Terlambat</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($terlambat as $tagihan)
                @php
                    $wa = $tagihan->pemesanan->user->whatsappLink($tagihan->pesanTagihan());
                    $hariTerlambat = (int) $tagihan->jatuh_tempo->diffInDays(today());
                    $mingguTerlambat = intdiv($hariTerlambat, 7);
                @endphp
                <tr>
                    <td>{{ $tagihan->pemesanan->user->name }}</td>
                    <td>{{ $tagihan->pemesanan->kavling->kode }}</td>
                    <td>Angsuran ke-{{ $tagihan->urutan }}</td>
                    <td>
                        {{ $hariTerlambat }} hari
                        @if ($mingguTerlambat >= 1)
                            ({{ $mingguTerlambat }} minggu)
                        @endif
                    </td>
                    <td><x-rupiah :value="$tagihan->denda_berjalan" /></td>
                    <td>
                        @if ($wa)
                            <a class="inline-flex flex-col items-start rounded-md border border-[1.5px] border-line bg-brand px-2 py-1.5 text-[22px] leading-[26px] text-white"
                               href="{{ $wa }}" target="_blank" rel="noopener">Hubungi WhatsApp</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Tidak ada tunggakan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection


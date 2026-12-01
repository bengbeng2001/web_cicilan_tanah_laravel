@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<h1 class="ui-title">Dashboard Admin</h1>

<div class="mt-6 flex flex-wrap gap-4 text-sm">
    <a class="ui-link" href="{{ route('admin.kavlings.index') }}">Kelola Kavling</a>
    <a class="ui-link" href="{{ route('admin.opsi.index') }}">Opsi DP &amp; Tenor</a>
    <a class="ui-link" href="{{ route('admin.pemesanan.index') }}">Daftar Pesanan</a>
    <a class="ui-link" href="{{ route('admin.verifikasi.index') }}">Verifikasi Pembayaran</a>
    <a class="ui-link" href="{{ route('admin.laporan.index') }}">Laporan</a>
    <a class="ui-link" href="{{ route('admin.log.index') }}">Log Aktivitas</a>
    <a class="ui-link" href="{{ route('admin.pengguna.index') }}">Pengguna</a>
    <a class="ui-link" href="{{ route('admin.pengaturan.index') }}">Pengaturan</a>
</div>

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

<h2 class="mt-8 text-lg font-bold">Daftar Tunggakan</h2>
<div class="ui-card mt-3 overflow-x-auto">
    <table class="ui-table">
        <thead class="bg-slate-50">
            <tr><th class="ui-th">Pembeli</th><th class="ui-th">Kavling</th><th class="ui-th">Jatuh tempo</th><th class="ui-th">Pokok</th><th class="ui-th">Denda</th><th class="ui-th"></th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @forelse ($terlambat as $tagihan)
                @php
                    $wa = $tagihan->pemesanan->user->whatsappLink($tagihan->pesanTagihan());
                @endphp
                <tr>
                    <td class="ui-td">{{ $tagihan->pemesanan->user->name }}</td>
                    <td class="ui-td">{{ $tagihan->pemesanan->kavling->kode }}</td>
                    <td class="ui-td">{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</td>
                    <td class="ui-td"><x-rupiah :value="$tagihan->nominal" /></td>
                    <td class="ui-td"><x-rupiah :value="$tagihan->denda_berjalan" /></td>
                    <td class="ui-td flex gap-4">
                        <a class="ui-link" href="{{ route('pemesanan.show', $tagihan->pemesanan) }}">Lihat</a>
                        @if ($wa)
                            <a class="ui-link" href="{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="ui-td text-muted">Tidak ada tunggakan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

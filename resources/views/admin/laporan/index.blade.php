@extends('layouts.admin')

@section('title', 'Laporan Pemasukan')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="ui-title">Laporan Pemasukan</h1>
        <p class="ui-subtitle mt-1">Pembayaran terverifikasi {{ $dari->format('d/m/Y') }} – {{ $sampai->format('d/m/Y') }}.</p>
    </div>
    <div class="flex gap-3">
        <a class="ui-btn-outline" href="{{ route('admin.laporan.csv', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()]) }}">Ekspor CSV</a>
        <a class="ui-btn-outline" href="{{ route('admin.laporan.pdf', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()]) }}">Ekspor PDF</a>
    </div>
</div>

<form method="GET" action="{{ route('admin.laporan.index') }}" class="ui-card mt-6 flex flex-wrap items-end gap-4 p-4">
    <label class="ui-label w-44"><span>Dari</span>
        <input type="date" name="dari" value="{{ $dari->toDateString() }}" class="ui-input">
    </label>
    <label class="ui-label w-44"><span>Sampai</span>
        <input type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="ui-input">
    </label>
    <button type="submit" class="ui-btn">Terapkan</button>
</form>

<div class="mt-6 grid gap-4 sm:grid-cols-3">
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Total pokok</p>
        <p class="mt-2 text-2xl font-bold"><x-rupiah :value="$ringkasan['pokok']" /></p>
    </div>
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Total denda</p>
        <p class="mt-2 text-2xl font-bold"><x-rupiah :value="$ringkasan['denda']" /></p>
    </div>
    <div class="ui-card p-5">
        <p class="text-xs font-semibold uppercase text-muted">Total pemasukan</p>
        <p class="mt-2 text-2xl font-bold"><x-rupiah :value="$ringkasan['total']" /></p>
    </div>
</div>

<h2 class="mt-8 text-lg font-bold">Rekap per Pembeli</h2>
<div class="ui-card mt-3 overflow-x-auto">
    <table class="ui-table">
        <thead class="bg-slate-50">
            <tr><th class="ui-th">Pembeli</th><th class="ui-th">Jumlah pembayaran</th><th class="ui-th">Total</th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @forelse ($ringkasan['perPembeli'] as $rekap)
                <tr>
                    <td class="ui-td font-semibold">{{ $rekap['nama'] }}</td>
                    <td class="ui-td">{{ $rekap['jumlah'] }}</td>
                    <td class="ui-td"><x-rupiah :value="$rekap['total']" /></td>
                </tr>
            @empty
                <tr><td colspan="3" class="ui-td text-muted">Belum ada pembayaran terverifikasi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<h2 class="mt-8 text-lg font-bold">Rincian Pembayaran</h2>
<div class="ui-card mt-3 overflow-x-auto">
    <table class="ui-table">
        <thead class="bg-slate-50">
            <tr><th class="ui-th">Tanggal</th><th class="ui-th">Kwitansi</th><th class="ui-th">Pembeli</th><th class="ui-th">Kavling</th><th class="ui-th">Jenis</th><th class="ui-th">Pokok</th><th class="ui-th">Denda</th><th class="ui-th">Total</th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @forelse ($ringkasan['pembayaran'] as $pembayaran)
                <tr>
                    <td class="ui-td">{{ $pembayaran->tgl_verifikasi->format('d/m/Y') }}</td>
                    <td class="ui-td font-semibold">{{ $pembayaran->no_kwitansi }}</td>
                    <td class="ui-td">{{ $pembayaran->tagihan->pemesanan->user->name }}</td>
                    <td class="ui-td">{{ $pembayaran->tagihan->pemesanan->kavling->kode }}</td>
                    <td class="ui-td capitalize">{{ $pembayaran->tagihan->jenis }}</td>
                    <td class="ui-td"><x-rupiah :value="$pembayaran->nominal_pokok" /></td>
                    <td class="ui-td"><x-rupiah :value="$pembayaran->denda" /></td>
                    <td class="ui-td"><x-rupiah :value="$pembayaran->total" /></td>
                </tr>
            @empty
                <tr><td colspan="8" class="ui-td text-muted">Belum ada pembayaran terverifikasi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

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
        <a href="{{ route('admin.tunggakan.index') }}" class="ui-link text-sm">Lihat tunggakan</a>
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
@endsection


@extends('layouts.app')

@section('title', 'Kavling '.$kavling->kode)

@section('content')
<a href="{{ route('pembeli.kavlings.index') }}" class="ui-link text-sm">Kembali ke denah</a>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div class="ui-card p-6">
        <h1 class="ui-title">Kavling {{ $kavling->kode }}</h1>
        <dl class="mt-4 divide-y divide-line text-sm">
            <div class="flex justify-between py-2"><dt class="text-muted">Blok / Nomor</dt><dd>{{ $kavling->blok }} / {{ $kavling->nomor }}</dd></div>
            <div class="flex justify-between py-2"><dt class="text-muted">Luas</dt><dd>{{ $kavling->luas_m2 }} m²</dd></div>
            <div class="flex justify-between py-2"><dt class="text-muted">Harga</dt><dd><x-rupiah :value="$kavling->harga" /></dd></div>
            <div class="flex justify-between py-2"><dt class="text-muted">Harga per m²</dt><dd><x-rupiah :value="$kavling->harga / $kavling->luas_m2" /></dd></div>
            <div class="flex justify-between py-2"><dt class="text-muted">Status</dt><dd class="capitalize">{{ $kavling->status }}</dd></div>
        </dl>
        @if ($kavling->keterangan)
            <p class="mt-4 text-sm text-muted">{{ $kavling->keterangan }}</p>
        @endif
    </div>

    @auth
        @if (auth()->user()->role === 'pembeli' && $kavling->status === 'tersedia')
            <div class="ui-card p-6">
                <h2 class="text-lg font-bold">Pilih Cara Bayar</h2>

                <form method="POST" action="{{ route('pembeli.pemesanan.store') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="kavling_id" value="{{ $kavling->id }}">
                    <input type="hidden" name="metode" value="cash">
                    <button type="submit" class="ui-btn w-full">Pesan Tunai</button>
                </form>

                @if ($opsi->isNotEmpty())
                    <form method="GET" action="{{ route('pembeli.kavlings.show', $kavling) }}" class="mt-6 grid gap-4 border-t border-line pt-5 sm:grid-cols-2">
                        <label class="ui-label">
                            <span>DP</span>
                            <select name="dp_persen" class="ui-input">
                                @foreach ($opsi->pluck('dp_persen')->unique() as $persen)
                                    <option value="{{ $persen }}" @selected($dpPersen === $persen)>{{ $persen }}%</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="ui-label">
                            <span>Tenor</span>
                            <select name="tenor_bulan" class="ui-input">
                                @foreach ($opsi->pluck('tenor_bulan')->unique() as $bulan)
                                    <option value="{{ $bulan }}" @selected($tenorBulan === $bulan)>{{ $bulan }} bulan</option>
                                @endforeach
                            </select>
                        </label>
                        <button type="submit" class="ui-btn-outline sm:col-span-2">Lihat Simulasi</button>
                    </form>

                    @if ($simulasi)
                        <div class="mt-4 rounded-md border border-line bg-slate-50 p-4 text-sm">
                            <div class="flex justify-between"><span>DP</span><span><x-rupiah :value="$simulasi['dp']" /></span></div>
                            <div class="flex justify-between"><span>Sisa tagihan</span><span><x-rupiah :value="$simulasi['pokok']" /></span></div>
                            <div class="flex justify-between"><span>Angsuran / bulan</span><span><x-rupiah :value="$simulasi['angsuran']" /></span></div>
                            <div class="flex justify-between"><span>Jumlah tagihan</span><span>{{ $simulasi['tenor'] + 1 }}</span></div>
                        </div>

                        <form method="POST" action="{{ route('pembeli.pemesanan.store') }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="kavling_id" value="{{ $kavling->id }}">
                            <input type="hidden" name="metode" value="cicil">
                            <input type="hidden" name="dp_persen" value="{{ $dpPersen }}">
                            <input type="hidden" name="tenor_bulan" value="{{ $tenorBulan }}">
                            <button type="submit" class="ui-btn w-full">Konfirmasi Cicilan</button>
                        </form>
                    @endif
                @endif
            </div>
        @endif
    @endauth
</div>
@endsection

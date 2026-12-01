@extends('layouts.app')

@section('title', 'Pesan '.$kavling->kode)

@section('content')
<a href="{{ route('pembeli.kavlings.index') }}" class="ui-link text-sm">Kembali ke denah</a>

<h1 class="ui-title mt-4">Pesan {{ $kavling->blok }} No. {{ $kavling->nomor }}</h1>
<p class="mt-1 text-[24px] leading-[29px] text-ink">
    Luas {{ rtrim(rtrim((string) $kavling->luas_m2, '0'), '.') }} m²,
    harga <x-rupiah :value="$kavling->harga" />
</p>

@if ($kavling->keterangan)
    <p class="mt-1 text-sm text-muted">{{ $kavling->keterangan }}</p>
@endif

@if ($kavling->status !== 'tersedia')
    <div class="ui-card mt-6 p-6 text-sm text-muted">Kavling ini tidak tersedia.</div>
@else
    <h2 class="mt-6 text-[24px] leading-[29px] font-bold text-ink">Metode pembayaran</h2>

    {{-- Metode pembayaran --}}
    <div class="mt-3 grid gap-8 sm:grid-cols-2">
        {{-- Cash --}}
        <form method="POST" action="{{ route('pembeli.pemesanan.store') }}"
              class="flex flex-col items-center gap-2 rounded-[14px] border-[1.5px] border-line bg-white px-4 py-[26px] text-center">
            @csrf
            <input type="hidden" name="kavling_id" value="{{ $kavling->id }}">
            <input type="hidden" name="metode" value="cash">
            <span class="w-full text-[24px] leading-[29px] font-bold text-ink">Cash</span>
            <span class="w-full text-[24px] leading-[29px] text-ink">Bayar lunas <x-rupiah :value="$kavling->harga" /></span>
            <button type="submit" class="ui-btn mt-4 w-full max-w-xs">Konfirmasi pesanan</button>
        </form>

        {{-- Cicil --}}
        <div class="rounded-[14px] border-[1.5px] border-brand bg-[#E0EDF5] px-4 py-[26px] text-center">
            <span class="block w-full text-[24px] leading-[29px] font-bold text-ink">Cicil</span>
            <span class="mt-2 block w-full text-[24px] leading-[29px] text-ink">DP lalu angsuran bulanan</span>
        </div>
    </div>

    @if ($opsi->isNotEmpty())
        {{-- Pengaturan dan ringkasan · Cicil --}}
        <h2 class="mt-8 text-[24px] leading-[29px] font-bold text-ink">Cicil</h2>

        <form method="GET" action="{{ route('pembeli.kavlings.show', $kavling) }}"
              class="mt-3 grid gap-8 sm:grid-cols-2">
            {{-- Pilihan cicilan --}}
            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-1">
                    <label class="text-[24px] leading-[29px] text-ink" for="dp_persen">DP</label>
                    <select id="dp_persen" name="dp_persen"
                            class="ui-input w-full rounded-md border-[1.5px] border-line px-3 py-3 text-muted">
                        @foreach ($opsi->pluck('dp_persen')->unique() as $persen)
                            <option value="{{ $persen }}" @selected($dpPersen === $persen)>{{ $persen }}%</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[24px] leading-[29px] text-ink" for="tenor_bulan">Tenor</label>
                    <select id="tenor_bulan" name="tenor_bulan"
                            class="ui-input w-full rounded-md border-[1.5px] border-line px-3 py-3 text-muted">
                        @foreach ($opsi->pluck('tenor_bulan')->unique() as $bulan)
                            <option value="{{ $bulan }}" @selected($tenorBulan === $bulan)>{{ $bulan }} bulan</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="ui-btn-outline sm:col-span-2">Lihat Simulasi</button>
            </div>

            {{-- Ringkasan cicilan --}}
            <div class="rounded-md border-[1.5px] border-line bg-[#F3F6FA] px-3 py-6 text-[24px] leading-[29px] text-ink">
                @if ($simulasi)
                    DP: <x-rupiah :value="$simulasi['dp']" /><br>
                    Sisa tagihan: <x-rupiah :value="$simulasi['pokok']" /><br>
                    Angsuran / bulan: <x-rupiah :value="$simulasi['angsuran']" /><br>
                    Jumlah tagihan: {{ $simulasi['tenor'] + 1 }}
                @else
                    Pilih DP dan tenor, lalu klik Lihat Simulasi.
                @endif
            </div>
        </form>

        {{-- Tabel tagihan (preview, tabel default) --}}
        @if ($simulasi)
            <div class="mt-8 overflow-x-auto">
                <table class="ui-table">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="ui-th">Tagihan</th>
                            <th class="ui-th">Jatuh tempo</th>
                            <th class="ui-th">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr>
                            <td class="ui-td">DP</td>
                            <td class="ui-td">{{ \Illuminate\Support\Carbon::parse($jadwal[0])->format('d/m/Y') }}</td>
                            <td class="ui-td"><x-rupiah :value="$simulasi['dp']" /></td>
                        </tr>
                        @for ($urutan = 1; $urutan <= $simulasi['tenor']; $urutan++)
                            <tr>
                                <td class="ui-td">Angsuran ke-{{ $urutan }}</td>
                                <td class="ui-td">{{ \Illuminate\Support\Carbon::parse($jadwal[$urutan])->format('d/m/Y') }}</td>
                                <td class="ui-td"><x-rupiah :value="app(\App\Services\CicilanService::class)->nominalAngsuranKe($simulasi['pokok'], $simulasi['tenor'], $urutan)" /></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            {{-- Konfirmasi pesanan --}}
            <form method="POST" action="{{ route('pembeli.pemesanan.store') }}" class="mt-6">
                @csrf
                <input type="hidden" name="kavling_id" value="{{ $kavling->id }}">
                <input type="hidden" name="metode" value="cicil">
                <input type="hidden" name="dp_persen" value="{{ $dpPersen }}">
                <input type="hidden" name="tenor_bulan" value="{{ $tenorBulan }}">
                <button type="submit" class="ui-btn">Konfirmasi pesanan</button>
            </form>
        @endif
    @endif
@endif
@endsection

@extends('layouts.app')

@section('title', 'Pesan '.$kavling->kode)

@section('content')
<a href="{{ route('pembeli.kavlings.index') }}" class="ui-link text-sm">Kembali ke denah</a>

<div class="mx-auto flex max-w-[1312px] flex-col gap-6">
    <div>
        <h1 class="ui-title">Pesan {{ $kavling->blok }} No. {{ $kavling->nomor }}</h1>
        <p class="mt-1 text-[24px] leading-[29px] text-ink">
            Luas {{ rtrim(rtrim((string) $kavling->luas_m2, '0'), '.') }} m²,
            harga <x-rupiah :value="$kavling->harga" />
        </p>
        @if ($kavling->keterangan)
            <p class="mt-1 text-sm text-muted">{{ $kavling->keterangan }}</p>
        @endif
    </div>

    @if ($kavling->status !== 'tersedia')
        <div class="ui-card p-6 text-sm text-muted">Kavling ini tidak tersedia.</div>
    @else
        <div>
            <h2 class="text-[24px] leading-[29px] font-bold text-ink">Metode pembayaran</h2>

            {{-- Tombol pilih metode: Cash / Cicil --}}
            <div class="mt-3 grid gap-8 sm:grid-cols-2">
                <a href="{{ route('pembeli.kavlings.show', $kavling).'?metode=cash' }}"
                   class="flex w-full flex-col items-center gap-2 rounded-[14px] border-[1.5px] px-4 py-[26px] text-center sm:w-[640px]
                          {{ $metode === 'cash' ? 'border-brand bg-[#E0EDF5]' : 'border-line bg-white' }}">
                    <span class="w-full text-[24px] leading-[29px] font-bold text-ink">Cash</span>
                    <span class="w-full text-[24px] leading-[29px] text-ink">Bayar lunas <x-rupiah :value="$kavling->harga" /></span>
                </a>
                <a href="{{ route('pembeli.kavlings.show', $kavling).'?metode=cicil' }}"
                   class="flex w-full flex-col items-center gap-2 rounded-[14px] border-[1.5px] px-4 py-[26px] text-center sm:w-[640px]
                          {{ $metode === 'cicil' ? 'border-brand bg-[#E0EDF5]' : 'border-line bg-white' }}">
                    <span class="w-full text-[24px] leading-[29px] font-bold text-ink">Cicil</span>
                    <span class="w-full text-[24px] leading-[29px] text-ink">DP lalu angsuran bulanan</span>
                </a>
            </div>
        </div>

        @if ($metode === 'cash')
            {{-- Ringkasan Cash --}}
            <div class="w-full rounded-md border-[1.5px] border-line bg-[#F3F6FA] px-3 py-6 text-[24px] leading-[29px] text-ink sm:w-[1312px]">
                Bayar lunas: <x-rupiah :value="$kavling->harga" />
            </div>

            <form method="POST" action="{{ route('pembeli.pemesanan.store') }}">
                @csrf
                <input type="hidden" name="kavling_id" value="{{ $kavling->id }}">
                <input type="hidden" name="metode" value="cash">
                <button type="submit"
                        class="ui-btn h-[64px] w-[320px] rounded-md border-[1.5px] border-line px-3 py-4 text-[24px] font-bold">
                    Konfirmasi pesanan
                </button>
            </form>
        @else
            @if ($opsi->isNotEmpty())
                {{-- Pengaturan dan ringkasan · Cicil --}}
                <form method="GET" action="{{ route('pembeli.kavlings.show', $kavling) }}"
                      class="grid gap-8 sm:grid-cols-2">
                    <input type="hidden" name="metode" value="cicil">

                    {{-- Pilihan cicilan --}}
                    <div class="flex w-full flex-col gap-6 sm:w-[640px]">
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
                    <div class="w-full rounded-md border-[1.5px] border-line bg-[#F3F6FA] px-3 py-6 text-[24px] leading-[29px] text-ink sm:w-[640px]">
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
                    <div class="overflow-x-auto">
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
                    <form method="POST" action="{{ route('pembeli.pemesanan.store') }}">
                        @csrf
                        <input type="hidden" name="kavling_id" value="{{ $kavling->id }}">
                        <input type="hidden" name="metode" value="cicil">
                        <input type="hidden" name="dp_persen" value="{{ $dpPersen }}">
                        <input type="hidden" name="tenor_bulan" value="{{ $tenorBulan }}">
                        <button type="submit"
                                class="ui-btn h-[64px] w-[320px] rounded-md border-[1.5px] border-line px-3 py-4 text-[24px] font-bold">
                            Konfirmasi pesanan
                        </button>
                    </form>
                @endif
            @endif
        @endif
    @endif
</div>
@endsection

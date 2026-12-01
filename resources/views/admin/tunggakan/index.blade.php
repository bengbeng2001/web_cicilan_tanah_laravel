@extends('layouts.app')

@section('title', 'Tunggakan')

@section('content')
<h1 class="ui-title">Tunggakan</h1>
<p class="ui-subtitle mt-1">Angsuran yang lewat jatuh tempo dan denda berjalan.</p>

<div class="ui-card mt-6 overflow-x-auto">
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

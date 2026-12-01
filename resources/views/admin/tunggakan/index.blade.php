@extends('layouts.app')

@section('title', 'Tunggakan')

@section('content')
<h1 class="ui-title">Tunggakan</h1>
<p class="ui-subtitle mt-1">Angsuran yang lewat jatuh tempo dan denda berjalan.</p>

<div class="ui-card mt-6 overflow-x-auto">
    <table class="ui-table">
        <thead class="bg-slate-50">
            <tr>
                <th class="ui-th">Pembeli</th>
                <th class="ui-th">Kavling</th>
                <th class="ui-th">Tagihan</th>
                <th class="ui-th">Terlambat</th>
                <th class="ui-th">Denda</th>
                <th class="ui-th">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line">
            @forelse ($terlambat as $tagihan)
                @php
                    $wa = $tagihan->pemesanan->user->whatsappLink($tagihan->pesanTagihan());
                    $hariTerlambat = (int) $tagihan->jatuh_tempo->diffInDays(today());
                    $mingguTerlambat = intdiv($hariTerlambat, 7);
                @endphp
                <tr>
                    <td class="ui-td">{{ $tagihan->pemesanan->user->name }}</td>
                    <td class="ui-td">{{ $tagihan->pemesanan->kavling->kode }}</td>
                    <td class="ui-td">Angsuran ke-{{ $tagihan->urutan }}</td>
                    <td class="ui-td">
                        {{ $hariTerlambat }} hari
                        @if ($mingguTerlambat >= 1)
                            ({{ $mingguTerlambat }} minggu)
                        @endif
                    </td>
                    <td class="ui-td"><x-rupiah :value="$tagihan->denda_berjalan" /></td>
                    <td class="ui-td">
                        @if ($wa)
                            <a class="ui-link" href="{{ $wa }}" target="_blank" rel="noopener">Hubungi WhatsApp</a>
                        @else
                            —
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

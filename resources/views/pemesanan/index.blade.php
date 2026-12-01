@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="flex items-center justify-between gap-4">
    <h1 class="ui-title">Pesanan Saya</h1>
    <a href="{{ route('pembeli.kavlings.index') }}" class="ui-link text-sm">Lihat denah</a>
</div>

@if ($pemesanan->isEmpty())
    <p class="ui-card mt-6 p-6 text-sm text-muted">Belum ada pesanan.</p>
@else
    <div class="ui-card mt-6 overflow-x-auto">
        <table class="ui-table">
            <thead class="bg-slate-50">
                <tr><th class="ui-th">Kode</th><th class="ui-th">Kavling</th><th class="ui-th">Metode</th><th class="ui-th">Status</th><th class="ui-th"></th></tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($pemesanan as $pesanan)
                    <tr>
                        <td class="ui-td font-semibold">{{ $pesanan->kode }}</td>
                        <td class="ui-td">{{ $pesanan->kavling->kode }}</td>
                        <td class="ui-td capitalize">{{ $pesanan->metode }}</td>
                        <td class="ui-td">{{ str_replace('_', ' ', $pesanan->status) }}</td>
                        <td class="ui-td"><a class="ui-link" href="{{ route('pembeli.pemesanan.show', $pesanan) }}">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection

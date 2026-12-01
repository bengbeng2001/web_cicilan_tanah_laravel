@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
    <h1 class="ui-title">Daftar Pesanan</h1>

    <div class="ui-card mt-6 overflow-x-auto">
        <table class="ui-table">
            <thead class="bg-slate-50">
                <tr>
                    <th class="ui-th">Kode</th>
                    <th class="ui-th">Pembeli</th>
                    <th class="ui-th">Kavling</th>
                    <th class="ui-th">Metode</th>
                    <th class="ui-th">Status</th>
                    <th class="ui-th">Detail Pesanan</th>
                    <th class="ui-th">Tambah Alasan Pembatalan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($pemesanan as $pesanan)
                    <tr>
                        <td class="ui-td font-semibold">{{ $pesanan->kode }}</td>
                        <td class="ui-td">{{ $pesanan->user->name }}</td>
                        <td class="ui-td">{{ $pesanan->kavling->kode }}</td>
                        <td class="ui-td capitalize">{{ $pesanan->metode }}</td>
                        <td class="ui-td">
                            {{ str_replace('_', ' ', $pesanan->status) }}
                            @if ($pesanan->alasan_batal && $pesanan->status === 'dibatalkan')
                                <span class="block text-xs text-muted">{{ $pesanan->alasan_batal }}</span>
                            @endif
                        </td>
                        <td class="ui-td"><a class="ui-link"
                                href="{{ route('admin.pemesanan.show', $pesanan) }}">Detail</a></td>
                        <td class="ui-td">
                            @if ($pesanan->dapatDibatalkan())
                                <form method="POST" action="{{ route('admin.pemesanan.batalkan', $pesanan) }}"
                                    class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="alasan" placeholder="Alasan" required
                                        class="ui-input w-40">
                                    <button type="submit" class="ui-btn-outline">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

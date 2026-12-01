@extends('layouts.app')

@section('title', 'Kelola Kavling')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="ui-title">Kelola Kavling</h1>
        <a href="{{ route('admin.kavlings.create') }}" class="ui-btn">Tambah Kavling</a>
    </div>

    <div class="ui-card mt-6 overflow-x-auto">
        <table class="ui-table">
            <thead class="bg-slate-50">
                <tr>
                    <th class="ui-th">Kode</th>
                    <th class="ui-th">Blok/No</th>
                    <th class="ui-th">Luas</th>
                    <th class="ui-th">Harga</th>
                    <th class="ui-th">Status</th>
                    <th class="ui-th">Aktif</th>
                    <th class="ui-th">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($kavlings as $kavling)
                    <tr>
                        <td class="ui-td font-semibold">{{ $kavling->kode }}</td>
                        <td class="ui-td">{{ $kavling->blok }} / {{ $kavling->nomor }}</td>
                        <td class="ui-td">{{ $kavling->luas_m2 }} m²</td>
                        <td class="ui-td"><x-rupiah :value="$kavling->harga" /></td>
                        <td class="ui-td capitalize">{{ $kavling->status }}</td>
                        <td class="ui-td">{{ $kavling->aktif ? 'Ya' : 'Tidak' }}</td>
                        <td class="ui-td">
                            @if (in_array($kavling->status, ['dipesan', 'terjual'], true))
                                <span class="text-xs text-muted">Terkunci</span>
                            @else
                                <a class="ui-link" href="{{ route('admin.kavlings.edit', $kavling) }}">Ubah</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

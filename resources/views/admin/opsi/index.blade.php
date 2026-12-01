@extends('layouts.app')

@section('title', 'Opsi DP dan Tenor')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="ui-title">Opsi DP dan Tenor</h1>
        <a href="{{ route('admin.opsi.create') }}" class="ui-btn">Tambah Opsi</a>
    </div>

    <div class="ui-card mt-6 overflow-x-auto">
        <table class="ui-table">
            <thead class="bg-slate-50">
                <tr>
                    <th class="ui-th">Kavling</th>
                    <th class="ui-th">DP</th>
                    <th class="ui-th">Tenor</th>
                    <th class="ui-th">Aktif</th>
                    <th class="ui-th">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($opsi as $item)
                    <tr>
                        <td class="ui-td">{{ $item->kavling?->kode ?? 'Semua kavling' }}</td>
                        <td class="ui-td">{{ $item->dp_persen }}%</td>
                        <td class="ui-td">{{ $item->tenor_bulan }} bulan</td>
                        <td class="ui-td">{{ $item->aktif ? 'Ya' : 'Tidak' }}</td>
                        <td class="ui-td flex gap-4">
                            <a class="ui-link" href="{{ route('admin.opsi.edit', $item) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.opsi.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-700 underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

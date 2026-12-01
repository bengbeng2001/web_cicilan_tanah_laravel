@extends('layouts.admin')

@section('title', 'Log Aktivitas')

@section('content')
<h1 class="ui-title">Log Aktivitas</h1>
<p class="ui-subtitle mt-1">Catatan aksi admin yang mengubah uang, harga, pesanan, dan pengaturan.</p>

<div class="ui-card mt-6 overflow-x-auto">
    <table class="ui-table">
        <thead class="bg-slate-50">
            <tr><th class="ui-th">Waktu</th><th class="ui-th">Pengguna</th><th class="ui-th">Aksi</th><th class="ui-th">Objek</th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @forelse ($logs as $log)
                <tr>
                    <td class="ui-td">{{ $log->waktu?->format('d/m/Y H:i') }}</td>
                    <td class="ui-td">{{ $log->user->name ?? 'Sistem' }}</td>
                    <td class="ui-td">{{ $log->aksi }}</td>
                    <td class="ui-td">{{ $log->objek }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="ui-td text-muted">Belum ada aktivitas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $logs->links() }}
</div>
@endsection

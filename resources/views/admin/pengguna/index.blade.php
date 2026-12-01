@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
<h1 class="ui-title">Kelola Pengguna</h1>
<p class="ui-subtitle mt-1">Reset kata sandi pembeli tanpa email. Sampaikan kata sandi baru secara langsung kepada pengguna.</p>

<div class="ui-card mt-6 overflow-x-auto">
    <table class="ui-table">
        <thead class="bg-slate-50">
            <tr><th class="ui-th">Nama</th><th class="ui-th">Email</th><th class="ui-th">No. HP</th><th class="ui-th">Peran</th><th class="ui-th">Reset kata sandi</th></tr>
        </thead>
        <tbody class="divide-y divide-line">
            @foreach ($pengguna as $akun)
                <tr>
                    <td class="ui-td font-semibold">{{ $akun->name }}</td>
                    <td class="ui-td">{{ $akun->email }}</td>
                    <td class="ui-td">{{ $akun->no_hp ?? '-' }}</td>
                    <td class="ui-td capitalize">{{ $akun->role }}</td>
                    <td class="ui-td">
                        <form method="POST" action="{{ route('admin.pengguna.sandi', $akun) }}" class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PUT')
                            <input type="password" name="password" placeholder="Sandi baru" autocomplete="new-password" required
                                class="ui-input w-36">
                            <input type="password" name="password_confirmation" placeholder="Ulangi" autocomplete="new-password" required
                                class="ui-input w-32">
                            <button type="submit" class="ui-btn-outline">Reset</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $pengguna->links() }}
</div>
@endsection

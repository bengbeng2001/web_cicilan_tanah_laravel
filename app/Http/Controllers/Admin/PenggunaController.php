<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        return view('admin.pengguna.index', [
            'pengguna' => User::orderBy('name')->paginate(20),
        ]);
    }

    public function resetSandi(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user->update(['password' => $data['password']]);

        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aksi' => 'reset kata sandi',
            'objek' => $user->email,
        ]);

        return back()->with('status', 'Kata sandi '.$user->name.' berhasil direset.');
    }
}

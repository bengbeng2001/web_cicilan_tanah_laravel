<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PembeliPengaturanController extends Controller
{
    public function index(): View
    {
        return view('pembeli.pengaturan', ['user' => auth()->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'email.unique' => 'Email sudah dipakai akun lain.',
        ]);

        $user->update($data);

        return back()->with('status', 'Perubahan disimpan.');
    }
}

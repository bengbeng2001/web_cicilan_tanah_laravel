<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kavling;
use App\Models\OpsiCicilan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpsiCicilanController extends Controller
{
    public function index(): View
    {
        return view('admin.opsi.index', [
            'opsi' => OpsiCicilan::with('kavling')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.opsi.form', [
            'opsi' => new OpsiCicilan,
            'kavlings' => Kavling::orderBy('kode')->get(['id', 'kode']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        OpsiCicilan::create($this->validasi($request));

        return redirect()->route('admin.opsi.index')->with('status', 'Opsi cicilan ditambahkan.');
    }

    public function edit(OpsiCicilan $opsi): View
    {
        return view('admin.opsi.form', [
            'opsi' => $opsi,
            'kavlings' => Kavling::orderBy('kode')->get(['id', 'kode']),
        ]);
    }

    public function update(Request $request, OpsiCicilan $opsi): RedirectResponse
    {
        $opsi->update($this->validasi($request));

        return redirect()->route('admin.opsi.index')->with('status', 'Opsi cicilan diperbarui.');
    }

    public function destroy(OpsiCicilan $opsi): RedirectResponse
    {
        $opsi->delete();

        return redirect()->route('admin.opsi.index')->with('status', 'Opsi cicilan dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kavling_id' => ['nullable', 'exists:kavlings,id'],
            'dp_persen' => ['required', 'integer', 'min:1', 'max:100'],
            'tenor_bulan' => ['required', 'integer', 'min:1', 'max:360'],
            'aktif' => ['boolean'],
        ]);

        $data['kavling_id'] = $data['kavling_id'] ?: null;
        $data['aktif'] = (bool) ($data['aktif'] ?? false);

        return $data;
    }
}

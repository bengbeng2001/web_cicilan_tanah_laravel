<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kavling;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KavlingController extends Controller
{
    public function index(): View
    {
        return view('admin.kavlings.index', ['kavlings' => Kavling::latest()->get()]);
    }

    public function create(): View
    {
        return view('admin.kavlings.form', ['kavling' => new Kavling]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        Kavling::create($this->atribut($data));

        return redirect()->route('admin.kavlings.index')->with('status', 'Kavling ditambahkan.');
    }

    public function edit(Kavling $kavling): View
    {
        $this->pastikanDapatDiubah($kavling);

        return view('admin.kavlings.form', compact('kavling'));
    }

    public function update(Request $request, Kavling $kavling): RedirectResponse
    {
        $this->pastikanDapatDiubah($kavling);

        $data = $this->validasi($request, $kavling);

        if ((int) $data['harga'] !== $kavling->harga) {
            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aksi' => 'ubah harga',
                'objek' => $kavling->kode,
            ]);
        }

        $kavling->update($this->atribut($data));

        return redirect()->route('admin.kavlings.index')->with('status', 'Kavling diperbarui.');
    }

    // Kavling yang sudah dipesan/terjual tidak boleh diubah (harga terkunci di pesanan).
    private function pastikanDapatDiubah(Kavling $kavling): void
    {
        if (in_array($kavling->status, ['dipesan', 'terjual'], true)) {
            throw ValidationException::withMessages([
                'status' => 'Kavling yang sudah dipesan atau terjual tidak dapat diubah.',
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request, ?Kavling $kavling = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('kavlings', 'kode')->ignore($kavling?->id)],
            'blok' => ['required', 'string', 'max:10'],
            'nomor' => ['required', 'string', 'max:10'],
            'luas_m2' => ['required', 'numeric', 'min:1'],
            'harga' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
            'aktif' => ['boolean'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function atribut(array $data): array
    {
        return [
            'kode' => $data['kode'],
            'blok' => $data['blok'],
            'nomor' => $data['nomor'],
            'luas_m2' => $data['luas_m2'],
            'harga' => $data['harga'],
            'keterangan' => $data['keterangan'] ?? null,
            'aktif' => (bool) ($data['aktif'] ?? false),
        ];
    }
}

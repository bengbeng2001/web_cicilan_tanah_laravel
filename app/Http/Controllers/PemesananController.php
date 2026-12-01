<?php

namespace App\Http\Controllers;

use App\Actions\BatalkanPemesanan;
use App\Actions\CreatePemesanan;
use App\Models\Kavling;
use App\Models\OpsiCicilan;
use App\Models\Pemesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PemesananController extends Controller
{
    public function index(): View
    {
        $pemesanan = Pemesanan::whereBelongsTo(auth()->user())
            ->with('kavling')
            ->latest()
            ->get();

        return view('pemesanan.index', compact('pemesanan'));
    }

    public function store(Request $request, CreatePemesanan $action): RedirectResponse
    {
        $data = $request->validate([
            'kavling_id' => ['required', 'exists:kavlings,id'],
            'metode' => ['required', 'in:cash,cicil'],
            'dp_persen' => ['required_if:metode,cicil', 'integer', 'min:1', 'max:100'],
            'tenor_bulan' => ['required_if:metode,cicil', 'integer', 'min:1', 'max:360'],
        ]);

        if ($data['metode'] === 'cicil' && ! $this->opsiTersedia($data)) {
            throw ValidationException::withMessages([
                'dp_persen' => 'DP atau tenor tidak tersedia untuk kavling ini.',
            ]);
        }

        $pemesanan = $action->handle(
            auth()->user(),
            Kavling::findOrFail($data['kavling_id']),
            $data['metode'],
            $data['dp_persen'] ?? null,
            $data['tenor_bulan'] ?? null,
        );

        return redirect()->route('pembeli.pemesanan.show', $pemesanan)
            ->with('status', 'Pesanan berhasil dibuat. Silakan unggah bukti pembayaran.');
    }

    public function show(Pemesanan $pemesanan): View
    {
        Gate::authorize('view', $pemesanan);

        $pemesanan->load(['kavling', 'tagihan' => [
            'pembayaran' => fn ($query) => $query->latest('id'),
        ]]);

        return view('pemesanan.show', compact('pemesanan'));
    }

    public function batalkan(Request $request, Pemesanan $pemesanan, BatalkanPemesanan $batalkan): RedirectResponse
    {
        // Pembeli hanya bisa membatalkan pesanannya sendiri.
        abort_unless($pemesanan->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'alasan' => ['nullable', 'string', 'max:255'],
        ]);

        $batalkan->handle($pemesanan, $request->user(), $data['alasan'] ?? 'Dibatalkan oleh pembeli');

        return redirect()->route('pembeli.pemesanan.show', $pemesanan)
            ->with('status', 'Pesanan dibatalkan.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function opsiTersedia(array $data): bool
    {
        return OpsiCicilan::where('aktif', true)
            ->where(fn ($query) => $query->whereNull('kavling_id')->orWhere('kavling_id', $data['kavling_id']))
            ->where('dp_persen', $data['dp_persen'])
            ->where('tenor_bulan', $data['tenor_bulan'])
            ->exists();
    }
}

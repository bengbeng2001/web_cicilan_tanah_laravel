<?php

namespace App\Http\Controllers;

use App\Models\Kavling;
use App\Models\OpsiCicilan;
use App\Services\CicilanService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KavlingController extends Controller
{
    public function __construct(private CicilanService $cicilan) {}

    public function index(): View
    {
        $kavlings = Kavling::where('aktif', true)
            ->orderBy('blok')
            ->orderBy('nomor')
            ->get();

        return view('kavlings.index', [
            'kavlingsByBlok' => $kavlings->groupBy('blok'),
            'warna' => [
                'tersedia' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
                'dipesan' => 'border-amber-200 bg-amber-50 text-amber-900',
                'terjual' => 'border-rose-200 bg-rose-50 text-rose-900',
            ],
        ]);
    }

    public function show(Request $request, Kavling $kavling): View
    {
        $opsi = OpsiCicilan::where('aktif', true)
            ->where(fn ($query) => $query->whereNull('kavling_id')->orWhere('kavling_id', $kavling->id))
            ->get();

        $dpOptions = $opsi->pluck('dp_persen')->unique()->values()->all();
        $tenorOptions = $opsi->pluck('tenor_bulan')->unique()->values()->all();

        $dpPersen = in_array((int) $request->query('dp_persen'), $dpOptions, true)
            ? (int) $request->query('dp_persen')
            : ($dpOptions[0] ?? 0);
        $tenorBulan = in_array((int) $request->query('tenor_bulan'), $tenorOptions, true)
            ? (int) $request->query('tenor_bulan')
            : ($tenorOptions[0] ?? 0);

        $metode = $request->query('metode') === 'cash' ? 'cash' : 'cicil';

        $simulasi = $metode === 'cicil' && $request->has('dp_persen') && $dpPersen > 0 && $tenorBulan > 0
            ? $this->cicilan->simulasi($kavling->harga, $dpPersen, $tenorBulan)
            : null;

        // Preview tagihan sebelum konfirmasi, sama seperti jadwal yang dibuat CreatePemesanan.
        $jadwal = $simulasi
            ? $this->cicilan->jadwal(today(), $tenorBulan)
            : [];

        return view('kavlings.show', compact('kavling', 'opsi', 'dpPersen', 'tenorBulan', 'simulasi', 'jadwal', 'metode'));
    }
}

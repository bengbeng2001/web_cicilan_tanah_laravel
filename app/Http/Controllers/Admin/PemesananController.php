<?php

namespace App\Http\Controllers\Admin;

use App\Actions\BatalkanPemesanan;
use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemesananController extends Controller
{
    public function index(): View
    {
        return view('admin.pemesanan.index', [
            'pemesanan' => Pemesanan::with('user', 'kavling')->latest()->get(),
        ]);
    }

    public function show(Pemesanan $pemesanan): View
    {
        $pemesanan->load([
            'kavling', 'user',
            'tagihan' => ['pembayaran' => fn ($query) => $query->latest('id')],
        ]);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    public function batalkan(Request $request, Pemesanan $pemesanan, BatalkanPemesanan $batalkan): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'max:255'],
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        $batalkan->handle($pemesanan, $request->user(), $data['alasan']);

        return back()->with('status', 'Pesanan '.$pemesanan->kode.' dibatalkan.');
    }
}

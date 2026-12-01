<?php

namespace App\Http\Controllers\Admin;

use App\Actions\VerifikasiPembayaran;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function index(): View
    {
        $pembayaran = Pembayaran::where('status', 'menunggu')
            ->with('tagihan.pemesanan.user', 'tagihan.pemesanan.kavling')
            ->latest('tgl_upload')
            ->get();

        return view('admin.verifikasi.index', compact('pembayaran'));
    }

    public function update(
        Request $request,
        Pembayaran $pembayaran,
        VerifikasiPembayaran $action,
    ): RedirectResponse {
        $setuju = $request->boolean('setuju');
        $data = $request->validate(
            $setuju ? ['alasan' => ['nullable']] : ['alasan' => ['required', 'string']],
            ['alasan.required' => 'Alasan penolakan wajib diisi.'],
        );

        $action->handle($pembayaran, auth()->user(), $setuju, $data['alasan'] ?? null);

        return redirect()->route('admin.verifikasi.index')
            ->with('status', $setuju ? 'Pembayaran diverifikasi.' : 'Pembayaran ditolak.');
    }
}

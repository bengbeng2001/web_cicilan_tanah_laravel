<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class KwitansiController extends Controller
{
    public function download(Pembayaran $pembayaran): Response
    {
        abort_unless($pembayaran->no_kwitansi !== null, 404);

        Gate::authorize('view', $pembayaran->tagihan->pemesanan);

        $pembayaran->load('tagihan.pemesanan.user', 'tagihan.pemesanan.kavling');

        return Pdf::loadView('kwitansi.pdf', compact('pembayaran'))
            ->download($pembayaran->no_kwitansi.'.pdf');
    }
}

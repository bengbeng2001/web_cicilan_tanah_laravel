<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\View\View;

class TunggakanController extends Controller
{
    public function index(): View
    {
        return view('admin.tunggakan.index', [
            'terlambat' => Tagihan::where('jenis', 'angsuran')
                ->where('status', 'belum_bayar')
                ->whereDate('jatuh_tempo', '<', today())
                ->with('pemesanan.user', 'pemesanan.kavling')
                ->oldest('jatuh_tempo')
                ->get(),
        ]);
    }
}

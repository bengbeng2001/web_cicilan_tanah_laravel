<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kavling;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Tagihan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'tersedia' => Kavling::where('status', 'tersedia')->where('aktif', true)->count(),
            'menunggu' => Pembayaran::where('status', 'menunggu')->count(),
            'terlambat' => Tagihan::where('jenis', 'angsuran')
                ->where('status', 'belum_bayar')
                ->whereDate('jatuh_tempo', '<', today())
                ->with('pemesanan.user', 'pemesanan.kavling')
                ->oldest('jatuh_tempo')
                ->get(),
            'totalDenda' => (int) Tagihan::where('status', 'belum_bayar')->sum('denda_berjalan'),
            'pesananAktif' => Pemesanan::where('status', 'aktif')->count(),
            'pemasukanBulanIni' => (int) Pembayaran::where('status', 'terverifikasi')
                ->whereBetween('tgl_verifikasi', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total'),
        ]);
    }
}

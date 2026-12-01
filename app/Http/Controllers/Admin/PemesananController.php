<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\View\View;

class PemesananController extends Controller
{
    public function index(): View
    {
        return view('admin.pemesanan.index', [
            'pemesanan' => Pemesanan::with('user', 'kavling')->latest()->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        return view('admin.pengaturan.index', [
            'pengaturan' => Pengaturan::pluck('nilai', 'kunci'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'denda_persen_per_minggu' => ['required', 'numeric', 'min:0'],
            'denda_maks_persen' => ['required', 'numeric', 'min:0', 'max:100'],
            'masa_tenggang_hari' => ['required', 'integer', 'min:0'],
            'rekening' => ['required', 'string', 'max:255'],
            // shortcut: batas waktu bayar belum dipakai, otomatisasi pembatalan masuk Fase 2.
            'batas_bayar_pesanan_hari' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($data as $kunci => $nilai) {
            Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
        }

        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aksi' => 'ubah pengaturan',
            'objek' => 'denda dan rekening',
        ]);

        return back()->with('status', 'Pengaturan disimpan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Services\CicilanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembayaranController extends Controller
{
    public function __construct(private CicilanService $cicilan) {}

    public function create(Tagihan $tagihan): View|RedirectResponse
    {
        Gate::authorize('view', $tagihan->pemesanan);

        if (! $this->dapatDibayar($tagihan)) {
            return redirect()->route('pembeli.pemesanan.show', $tagihan->pemesanan_id)
                ->with('status', 'Tagihan ini sudah tidak dapat dibayar.');
        }

        if ($tagihan->pembayaran()->where('status', 'menunggu')->exists()) {
            return redirect()->route('pembeli.pemesanan.show', $tagihan->pemesanan_id)
                ->with('status', 'Bukti masih menunggu verifikasi.');
        }

        return view('pembayaran.create', [
            'tagihan' => $tagihan->load('pemesanan.kavling'),
            'rekening' => Pengaturan::nilai('rekening', 'BCA 1234567890 a.n. PT Tanah Sejahtera'),
            'denda' => $this->hitungDenda($tagihan),
        ]);
    }

    public function store(Request $request, Tagihan $tagihan): RedirectResponse
    {
        Gate::authorize('view', $tagihan->pemesanan);

        $data = $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti.mimes' => 'Bukti harus berupa file JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);

        if (! $this->dapatDibayar($tagihan)) {
            return redirect()->route('pembeli.pemesanan.show', $tagihan->pemesanan_id)
                ->with('status', 'Tagihan ini sudah tidak dapat dibayar.');
        }

        if ($tagihan->pembayaran()->where('status', 'menunggu')->exists()) {
            return redirect()->route('pembeli.pemesanan.show', $tagihan->pemesanan_id)
                ->with('status', 'Bukti masih menunggu verifikasi.');
        }

        $denda = $this->hitungDenda($tagihan);

        Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'nominal_pokok' => $tagihan->nominal,
            'denda' => $denda,
            'total' => $tagihan->nominal + $denda,
            'bukti_path' => $data['bukti']->store('bukti', 'local'),
            'tgl_upload' => now(),
            'status' => 'menunggu',
        ]);

        $tagihan->update(['status' => 'menunggu_verifikasi']);

        return redirect()->route('pembeli.pemesanan.show', $tagihan->pemesanan_id)
            ->with('status', 'Bukti berhasil diunggah dan menunggu verifikasi.');
    }

    public function bukti(Pembayaran $pembayaran): StreamedResponse
    {
        Gate::authorize('view', $pembayaran->tagihan->pemesanan);

        return Storage::disk('local')->download(
            $pembayaran->bukti_path,
            'bukti-'.$pembayaran->id.'.'.pathinfo($pembayaran->bukti_path, PATHINFO_EXTENSION),
        );
    }

    private function dapatDibayar(Tagihan $tagihan): bool
    {
        return $tagihan->status !== 'lunas'
            && ! in_array($tagihan->pemesanan->status, ['dibatalkan', 'lunas'], true);
    }

    private function hitungDenda(Tagihan $tagihan): int
    {
        if ($tagihan->jenis !== 'angsuran') {
            return 0;
        }

        return $this->cicilan->hitungDenda(
            $tagihan->nominal,
            $tagihan->jatuh_tempo,
            now(),
            (float) Pengaturan::nilai('denda_persen_per_minggu', '0.1'),
            (float) Pengaturan::nilai('denda_maks_persen', '5'),
            (int) Pengaturan::nilai('masa_tenggang_hari', '0'),
        );
    }
}

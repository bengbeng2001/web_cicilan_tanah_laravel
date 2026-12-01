<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        [$dari, $sampai] = $this->periode($request);

        return view('admin.laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'ringkasan' => $this->ringkasan($dari, $sampai),
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        [$dari, $sampai] = $this->periode($request);
        $ringkasan = $this->ringkasan($dari, $sampai);

        return response()->streamDownload(function () use ($ringkasan): void {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['Tanggal', 'No Kwitansi', 'Pembeli', 'Kavling', 'Jenis', 'Pokok', 'Denda', 'Total']);

            foreach ($ringkasan['pembayaran'] as $pembayaran) {
                $pemesanan = $pembayaran->tagihan->pemesanan;

                fputcsv($out, [
                    $pembayaran->tgl_verifikasi->format('Y-m-d'),
                    $pembayaran->no_kwitansi,
                    $pemesanan->user->name,
                    $pemesanan->kavling->kode,
                    $pembayaran->tagihan->jenis,
                    $pembayaran->nominal_pokok,
                    $pembayaran->denda,
                    $pembayaran->total,
                ]);
            }

            fclose($out);
        }, 'laporan-'.$dari->format('Ymd').'-'.$sampai->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function pdf(Request $request): Response
    {
        [$dari, $sampai] = $this->periode($request);

        return Pdf::loadView('admin.laporan.pdf', [
            'dari' => $dari,
            'sampai' => $sampai,
            'ringkasan' => $this->ringkasan($dari, $sampai),
        ])->download('laporan-'.$dari->format('Ymd').'-'.$sampai->format('Ymd').'.pdf');
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function periode(Request $request): array
    {
        $data = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        return [
            Carbon::parse($data['dari'] ?? now()->startOfMonth()->toDateString())->startOfDay(),
            Carbon::parse($data['sampai'] ?? now()->endOfMonth()->toDateString())->endOfDay(),
        ];
    }

    /**
     * @return array{pembayaran: Collection<int, Pembayaran>, total: int, pokok: int, denda: int, perPembeli: Collection<int, array{nama: string, jumlah: int, total: int}>}
     */
    private function ringkasan(Carbon $dari, Carbon $sampai): array
    {
        $pembayaran = Pembayaran::where('status', 'terverifikasi')
            ->whereBetween('tgl_verifikasi', [$dari, $sampai])
            ->with('tagihan.pemesanan.user', 'tagihan.pemesanan.kavling')
            ->get()
            ->sortByDesc(fn (Pembayaran $item) => $item->tgl_verifikasi)
            ->values();

        return [
            'pembayaran' => $pembayaran,
            'pokok' => (int) $pembayaran->sum('nominal_pokok'),
            'denda' => (int) $pembayaran->sum('denda'),
            'total' => (int) $pembayaran->sum('total'),
            'perPembeli' => $pembayaran
                ->groupBy(fn (Pembayaran $item) => $item->tagihan->pemesanan->user_id)
                ->map(fn (Collection $rows) => [
                    'nama' => $rows->first()->tagihan->pemesanan->user->name,
                    'jumlah' => $rows->count(),
                    'total' => (int) $rows->sum('total'),
                ])
                ->sortByDesc('total')
                ->values(),
        ];
    }
}

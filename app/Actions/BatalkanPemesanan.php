<?php

namespace App\Actions;

use App\Models\Kavling;
use App\Models\LogAktivitas;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BatalkanPemesanan
{
    public function handle(Pemesanan $pemesanan, ?User $oleh, string $alasan): void
    {
        DB::transaction(function () use ($pemesanan, $oleh, $alasan) {
            $terkunci = Pemesanan::whereKey($pemesanan->id)->lockForUpdate()->firstOrFail();

            if (in_array($terkunci->status, ['lunas', 'dibatalkan'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan ini tidak dapat dibatalkan.',
                ]);
            }

            // Tanpa alur refund, membatalkan pesanan berbayar akan menghilangkan catatan uang pembeli.
            if (Pembayaran::whereIn('tagihan_id', $terkunci->tagihan()->select('id'))
                ->whereIn('status', ['menunggu', 'terverifikasi'])
                ->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan masih punya bukti bayar yang menunggu atau sudah terverifikasi. Selesaikan pembayaran/refund secara manual terlebih dahulu.',
                ]);
            }

            $terkunci->update([
                'status' => 'dibatalkan',
                'alasan_batal' => $alasan,
            ]);

            Kavling::whereKey($terkunci->kavling_id)->lockForUpdate()->firstOrFail()
                ->update(['status' => 'tersedia']);

            LogAktivitas::create([
                'user_id' => $oleh?->id,
                'aksi' => $oleh ? 'batalkan pesanan' : 'batalkan pesanan otomatis',
                'objek' => $terkunci->kode,
            ]);
        }, attempts: 5);
    }
}

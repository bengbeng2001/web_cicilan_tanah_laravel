<?php

namespace App\Actions;

use App\Models\Kavling;
use App\Models\LogAktivitas;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VerifikasiPembayaran
{
    public function handle(Pembayaran $pembayaran, User $admin, bool $setuju, ?string $alasan = null): void
    {
        DB::transaction(function () use ($pembayaran, $admin, $setuju, $alasan) {
            $bukti = Pembayaran::whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();

            if ($bukti->status !== 'menunggu') {
                throw ValidationException::withMessages(['status' => 'Bukti ini sudah diproses.']);
            }

            if (! $setuju && blank($alasan)) {
                throw ValidationException::withMessages(['alasan' => 'Alasan penolakan wajib diisi.']);
            }

            $tagihan = Tagihan::whereKey($bukti->tagihan_id)->lockForUpdate()->firstOrFail();
            $pemesanan = Pemesanan::whereKey($tagihan->pemesanan_id)->lockForUpdate()->firstOrFail();

            if ($setuju) {
                $pengaturan = Pengaturan::firstOrCreate(['kunci' => 'kwitansi_terakhir'], ['nilai' => '0']);
                $pengaturan = Pengaturan::whereKey($pengaturan->id)->lockForUpdate()->firstOrFail();
                $nomor = (int) $pengaturan->nilai + 1;
                $pengaturan->update(['nilai' => (string) $nomor]);

                $bukti->update([
                    'status' => 'terverifikasi',
                    'no_kwitansi' => sprintf('KW-%04d', $nomor),
                    'diverifikasi_oleh' => $admin->id,
                    'tgl_verifikasi' => now(),
                ]);
                $tagihan->update(['status' => 'lunas']);

                if ($pemesanan->metode === 'cash' || $tagihan->jenis === 'dp') {
                    Kavling::whereKey($pemesanan->kavling_id)->lockForUpdate()->firstOrFail()
                        ->update(['status' => 'terjual']);
                }

                $status = $pemesanan->tagihan()->where('status', '!=', 'lunas')->exists()
                    ? 'aktif'
                    : 'lunas';
                $pemesanan->update(['status' => $status]);
            } else {
                $bukti->update([
                    'status' => 'ditolak',
                    'alasan_tolak' => $alasan,
                    'diverifikasi_oleh' => $admin->id,
                    'tgl_verifikasi' => now(),
                ]);
                $tagihan->update(['status' => 'belum_bayar']);
            }

            LogAktivitas::create([
                'user_id' => $admin->id,
                'aksi' => $setuju ? 'verifikasi pembayaran' : 'tolak pembayaran',
                'objek' => $bukti->no_kwitansi ?? $bukti->id,
            ]);
        }, attempts: 5);
    }
}

<?php

namespace App\Actions;

use App\Models\Kavling;
use App\Models\Pemesanan;
use App\Models\Tagihan;
use App\Models\User;
use App\Services\CicilanService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreatePemesanan
{
    public function __construct(private CicilanService $cicilan) {}

    public function handle(
        User $user,
        Kavling $kavling,
        string $metode,
        ?int $dpPersen = null,
        ?int $tenor = null,
    ): Pemesanan {
        return DB::transaction(function () use ($user, $kavling, $metode, $dpPersen, $tenor) {
            // Kunci baris kavling supaya dua pembeli tidak bisa memesan kavling yang sama.
            $kavlingTerkunci = Kavling::whereKey($kavling->id)->lockForUpdate()->firstOrFail();

            if (! $kavlingTerkunci->aktif || $kavlingTerkunci->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'kavling_id' => 'Kavling ini tidak tersedia.',
                ]);
            }

            $harga = $kavlingTerkunci->harga;
            $simulasi = $metode === 'cicil'
                ? $this->cicilan->simulasi($harga, (int) $dpPersen, (int) $tenor)
                : null;

            $pemesanan = Pemesanan::create([
                'kode' => 'PSN-'.Str::upper(Str::random(8)),
                'user_id' => $user->id,
                'kavling_id' => $kavlingTerkunci->id,
                'metode' => $metode,
                'harga_terkunci' => $harga,
                'dp_persen' => $simulasi ? $dpPersen : null,
                'tenor_bulan' => $simulasi ? $tenor : null,
                'nominal_angsuran' => $simulasi['angsuran'] ?? null,
                'status' => 'menunggu_pembayaran',
                'tgl_pesan' => today()->toDateString(),
            ]);

            if ($simulasi === null) {
                Tagihan::create([
                    'pemesanan_id' => $pemesanan->id,
                    'jenis' => 'cash',
                    'urutan' => 0,
                    'jatuh_tempo' => today()->toDateString(),
                    'nominal' => $harga,
                ]);
            } else {
                $jadwal = $this->cicilan->jadwal(today(), (int) $tenor);

                Tagihan::create([
                    'pemesanan_id' => $pemesanan->id,
                    'jenis' => 'dp',
                    'urutan' => 0,
                    'jatuh_tempo' => $jadwal[0],
                    'nominal' => $simulasi['dp'],
                ]);

                for ($urutan = 1; $urutan <= (int) $tenor; $urutan++) {
                    Tagihan::create([
                        'pemesanan_id' => $pemesanan->id,
                        'jenis' => 'angsuran',
                        'urutan' => $urutan,
                        'jatuh_tempo' => $jadwal[$urutan],
                        'nominal' => $this->cicilan->nominalAngsuranKe($simulasi['pokok'], (int) $tenor, $urutan),
                    ]);
                }
            }

            $kavlingTerkunci->update(['status' => 'dipesan']);

            return $pemesanan;
        }, attempts: 5);
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class CicilanService
{
    /**
     * @return array{dp: int, pokok: int, angsuran: int, tenor: int}
     */
    public function simulasi(int $harga, int $dpPersen, int $tenor): array
    {
        $dp = (int) round($harga * $dpPersen / 100);
        $pokok = $harga - $dp;

        return [
            'dp' => $dp,
            'pokok' => $pokok,
            'angsuran' => (int) round($pokok / $tenor),
            'tenor' => $tenor,
        ];
    }

    /**
     * Indeks 0 adalah tanggal konfirmasi (DP/cash), sisanya angsuran bulanan.
     *
     * @return array<int, string>
     */
    public function jadwal(Carbon $tanggal, int $tenor): array
    {
        $jadwal = [$tanggal->toDateString()];

        for ($bulan = 1; $bulan <= $tenor; $bulan++) {
            $jadwal[] = $tanggal->copy()->addMonthsNoOverflow($bulan)->toDateString();
        }

        return $jadwal;
    }

    public function nominalAngsuranKe(int $pokok, int $tenor, int $urutan): int
    {
        $angsuran = (int) round($pokok / $tenor);

        if ($urutan === $tenor) {
            return $pokok - ($angsuran * ($tenor - 1));
        }

        return $angsuran;
    }

    public function hitungDenda(
        int $pokok,
        Carbon $jatuhTempo,
        Carbon $tglUpload,
        float $persenPerMinggu,
        float $maksPersen,
        int $masaTenggang,
    ): int {
        $hariTerlambat = (int) floor($jatuhTempo->diffInDays($tglUpload, false) - $masaTenggang);

        if ($hariTerlambat <= 0) {
            return 0;
        }

        $minggu = (int) ceil($hariTerlambat / 7);
        $denda = (int) round($pokok * $persenPerMinggu / 100 * $minggu);
        $maksimal = (int) round($pokok * $maksPersen / 100);

        return min($denda, $maksimal);
    }
}

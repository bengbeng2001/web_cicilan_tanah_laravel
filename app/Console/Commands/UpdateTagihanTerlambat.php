<?php

namespace App\Console\Commands;

use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Services\CicilanService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:update-tagihan-terlambat')]
#[Description('Memperbarui denda berjalan untuk angsuran yang terlambat')]
class UpdateTagihanTerlambat extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(CicilanService $cicilan): int
    {
        $persen = (float) Pengaturan::nilai('denda_persen_per_minggu', '0.1');
        $maksimal = (float) Pengaturan::nilai('denda_maks_persen', '5');
        $tenggang = (int) Pengaturan::nilai('masa_tenggang_hari', '0');
        $terubah = 0;

        Tagihan::where('jenis', 'angsuran')
            ->where('status', 'belum_bayar')
            ->chunkById(200, function ($tagihans) use ($cicilan, $persen, $maksimal, $tenggang, &$terubah) {
                foreach ($tagihans as $tagihan) {
                    $denda = $cicilan->hitungDenda(
                        $tagihan->nominal,
                        $tagihan->jatuh_tempo,
                        now(),
                        $persen,
                        $maksimal,
                        $tenggang,
                    );

                    if ($denda !== $tagihan->denda_berjalan) {
                        $tagihan->update(['denda_berjalan' => $denda]);
                        $terubah++;
                    }
                }
            });

        $this->info("Denda diperbarui untuk {$terubah} tagihan.");

        return self::SUCCESS;
    }
}

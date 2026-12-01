<?php

namespace App\Console\Commands;

use App\Actions\BatalkanPemesanan;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:batalkan-pesanan-kedaluwarsa')]
#[Description('Membatalkan pesanan yang melewati batas waktu pembayaran')]
class BatalkanPesananKedaluwarsa extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(BatalkanPemesanan $batalkan): int
    {
        $batas = (int) Pengaturan::nilai('batas_bayar_pesanan_hari', '3');
        $kedaluwarsa = today()->subDays($batas);

        $jumlah = 0;

        Pemesanan::where('status', 'menunggu_pembayaran')
            ->whereDate('tgl_pesan', '<=', $kedaluwarsa)
            ->whereDoesntHave('tagihan.pembayaran', fn ($query) => $query->whereIn('status', ['menunggu', 'terverifikasi']))
            ->chunkById(100, function ($pemesanans) use ($batalkan, &$jumlah) {
                foreach ($pemesanans as $pemesanan) {
                    $batalkan->handle($pemesanan, null, 'Batas waktu pembayaran terlampaui');
                    $jumlah++;
                }
            });

        $this->info("{$jumlah} pesanan dibatalkan.");

        return self::SUCCESS;
    }
}

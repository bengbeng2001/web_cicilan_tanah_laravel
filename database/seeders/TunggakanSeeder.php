<?php

namespace Database\Seeders;

use App\Models\Kavling;
use App\Models\Pemesanan;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TunggakanSeeder extends Seeder
{
    /**
     * Contoh pembeli dengan satu tagihan angsuran terlambat (tunggakan) supaya tautan WhatsApp bisa dilihat.
     */
    public function run(): void
    {
        $pembeli = User::firstOrCreate(
            ['email' => 'budi@tanah.test'],
            [
                'name' => 'Budi Santoso',
                'no_hp' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'pembeli',
            ]
        );

        $kavling = Kavling::firstOrCreate(
            ['kode' => 'A-03'],
            ['blok' => 'A', 'nomor' => '3', 'luas_m2' => 130, 'harga' => 135_000_000, 'aktif' => true]
        );
        $kavling->update(['status' => 'terjual']);

        $pemesanan = Pemesanan::firstOrCreate(
            ['kode' => 'PSN-TUNGGAK'],
            [
                'user_id' => $pembeli->id,
                'kavling_id' => $kavling->id,
                'metode' => 'cicil',
                'harga_terkunci' => $kavling->harga,
                'dp_persen' => 20,
                'tenor_bulan' => 12,
                'nominal_angsuran' => 9_000_000,
                'status' => 'aktif',
                'tgl_pesan' => today()->subMonths(4)->toDateString(),
            ]
        );

        Tagihan::firstOrCreate(
            ['pemesanan_id' => $pemesanan->id, 'jenis' => 'angsuran', 'urutan' => 3],
            [
                'jatuh_tempo' => today()->subDays(10)->toDateString(),
                'nominal' => 9_000_000,
                'status' => 'belum_bayar',
                'denda_berjalan' => 18_000,
            ]
        );
    }
}

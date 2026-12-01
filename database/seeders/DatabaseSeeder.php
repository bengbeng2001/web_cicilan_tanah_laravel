<?php

namespace Database\Seeders;

use App\Models\Kavling;
use App\Models\OpsiCicilan;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@tanah.test',
            'no_hp' => '08120000000',
            'password' => Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Pembeli Demo',
            'email' => 'pembeli@tanah.test',
            'no_hp' => '081234567890',
        ]);

        foreach ([
            'denda_persen_per_minggu' => '0.1',
            'denda_maks_persen' => '5',
            'masa_tenggang_hari' => '0',
            'batas_bayar_pesanan_hari' => '3',
            'rekening' => 'BCA 1234567890 a.n. PT Tanah Sejahtera',
            'kwitansi_terakhir' => '0',
        ] as $kunci => $nilai) {
            Pengaturan::firstOrCreate(compact('kunci'), compact('nilai'));
        }

        foreach ([10, 20, 30, 50] as $dp) {
            foreach ([12, 24, 36] as $tenor) {
                OpsiCicilan::firstOrCreate([
                    'kavling_id' => null,
                    'dp_persen' => $dp,
                    'tenor_bulan' => $tenor,
                ], ['aktif' => true]);
            }
        }

        foreach (['A', 'B', 'C'] as $blok) {
            for ($nomor = 1; $nomor <= 4; $nomor++) {
                Kavling::firstOrCreate([
                    'kode' => sprintf('%s-%02d', $blok, $nomor),
                ], [
                    'blok' => $blok,
                    'nomor' => (string) $nomor,
                    'luas_m2' => 100 + ($nomor * 10),
                    'harga' => 120_000_000 + ($nomor * 5_000_000),
                    'status' => 'tersedia',
                    'keterangan' => null,
                    'aktif' => true,
                ]);
            }
        }
    }
}

<?php

namespace Database\Factories;

use App\Models\Kavling;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pemesanan>
 */
class PemesananFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => 'PSN-'.fake()->unique()->numerify('#####'),
            'user_id' => User::factory(),
            'kavling_id' => Kavling::factory(),
            'metode' => 'cicil',
            'harga_terkunci' => 135_000_000,
            'dp_persen' => 20,
            'tenor_bulan' => 12,
            'nominal_angsuran' => 9_000_000,
            'status' => 'menunggu_pembayaran',
            'tgl_pesan' => now()->toDateString(),
        ];
    }
}

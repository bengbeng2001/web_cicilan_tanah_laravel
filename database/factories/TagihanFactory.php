<?php

namespace Database\Factories;

use App\Models\Pemesanan;
use App\Models\Tagihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tagihan>
 */
class TagihanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pemesanan_id' => Pemesanan::factory(),
            'jenis' => 'angsuran',
            'urutan' => 1,
            'jatuh_tempo' => now()->toDateString(),
            'nominal' => 9_000_000,
            'status' => 'belum_bayar',
        ];
    }
}

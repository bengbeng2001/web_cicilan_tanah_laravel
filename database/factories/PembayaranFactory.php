<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tagihan_id' => Tagihan::factory(),
            'nominal_pokok' => 9_000_000,
            'denda' => 0,
            'total' => 9_000_000,
            'bukti_path' => 'bukti/contoh.jpg',
            'tgl_upload' => now(),
            'status' => 'menunggu',
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Kavling;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kavling>
 */
class KavlingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => 'K-'.fake()->unique()->numerify('#####'),
            'blok' => fake()->randomElement(['A', 'B', 'C']),
            'nomor' => (string) fake()->numberBetween(1, 60),
            'luas_m2' => fake()->randomFloat(2, 60, 500),
            'harga' => fake()->numberBetween(60, 200) * 1_000_000,
            'status' => 'tersedia',
            'keterangan' => null,
            'aktif' => true,
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\OpsiCicilan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OpsiCicilan>
 */
class OpsiCicilanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kavling_id' => null,
            'dp_persen' => fake()->randomElement([10, 20, 30, 50]),
            'tenor_bulan' => fake()->randomElement([12, 24, 36]),
            'aktif' => true,
        ];
    }
}

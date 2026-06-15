<?php

namespace Database\Factories;

use App\Models\StockReturn;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockReturn>
 */
class StockReturnFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_kendaraan' => $this->faker->word(),
            'sisa_berat' => $this->faker->randomFloat(2, 0, 50),
            'foto' => null,
            'tanggal_kembali' => now(),
        ];
    }
}

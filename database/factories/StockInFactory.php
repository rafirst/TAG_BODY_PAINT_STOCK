<?php

namespace Database\Factories;

use App\Models\StockIn;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockIn>
 */
class StockInFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'no_invoice' => 'INV-'.$this->faker->unique()->bothify('####-########'),
            'jumlah' => $this->faker->numberBetween(1, 100),
            'berat' => $this->faker->numberBetween(1, 50) + $this->faker->randomFloat(2, 0, 0.99),
            'tanggal_masuk' => now(),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}

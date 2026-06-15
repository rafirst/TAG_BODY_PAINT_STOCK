<?php

namespace Database\Factories;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stock>
 */
class StockFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_barang' => $this->faker->unique()->bothify('??-#####'),
            'nama_barang' => $this->faker->word(),
            'stok_saat_ini' => $this->faker->numberBetween(0, 100),
            'berat_total' => $this->faker->randomFloat(2, 0, 1000),
            'satuan' => $this->faker->randomElement(['pcs', 'kg', 'liter', 'meter', 'box']),
            'foto' => null,
        ];
    }
}

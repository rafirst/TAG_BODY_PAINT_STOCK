<?php

namespace Database\Factories;

use App\Models\StockOut;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockOut>
 */
class StockOutFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'no_work_order' => 'WO-'.$this->faker->unique()->bothify('####-########'),
            'nama_konsumen' => $this->faker->name(),
            'jenis_kendaraan' => $this->faker->randomElement(['Mobil', 'Motor', 'Truk', 'Bus']),
            'keterangan_kerusakan' => $this->faker->paragraph(),
            'jumlah_keluar' => $this->faker->numberBetween(1, 50),
            'tanggal_keluar' => now(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Farmasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Farmasi>
 */
class FarmasiFactory extends Factory
{
    protected $model = Farmasi::class;

    public function definition(): array
    {
        $hargaBeli = $this->faker->numberBetween(3000, 100000);

        return [
            'kode_obat' => strtoupper($this->faker->unique()->bothify('OBT-######')),
            'nama_obat' => ucwords($this->faker->unique()->words(3, true)),
            'generik' => $this->faker->optional()->word(),
            'kategori' => $this->faker->randomElement([
                          'Analgesik', 'Antibiotik', 'Antasida', 'Antihistamin',
                          'Antidiabetes', 'Antihipertensi', 'Vitamin', 'Alkes',
                      ]),
            'satuan' => $this->faker->randomElement(['Tablet', 'Kapsul', 'Botol', 'Strip']),
            'stok_tersedia' => $this->faker->numberBetween(10, 100),
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaBeli + $this->faker->numberBetween(5000, 150000),
            'stok_minimum' => $this->faker->numberBetween(5, 20),
            'is_active' => true,
        ];
    }
}

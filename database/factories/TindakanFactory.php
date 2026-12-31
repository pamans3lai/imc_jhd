<?php

namespace Database\Factories;

use App\Models\Tindakan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tindakan>
 */
class TindakanFactory extends Factory
{
    protected $model = Tindakan::class;

    public function definition(): array
    {
        return [
            'kode_tindakan' => 'TDK-' . $this->faker->unique()->numerify('###'),
            'nama_tindakan' => $this->faker->randomElement([
                'Pemeriksaan Umum',
                'Pembersihan Luka',
                'Jahit Luka Ringan',
                'Nebulizer',
                'Cek Tekanan Darah',
                'Ekstraksi Kuku',
                'Suntik Vitamin',
            ]),
            'tarif'         => $this->faker->randomElement([25000, 50000, 75000, 100000, 150000, 250000]),
            'kategori'      => $this->faker->randomElement(['Umum', 'Bedah Minor', 'Poli Gigi', 'Gawat Darurat']),
            'keterangan'    => $this->faker->optional()->sentence(),
            'is_active'     => true,
        ];
    }
}

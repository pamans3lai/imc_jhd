<?php

namespace Database\Factories;

use App\Models\Dokter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dokter>
 */
class DokterFactory extends Factory
{
    protected $model = Dokter::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');

        $spesialisasi = [
        'Dokter Umum',
        'Spesialis Penyakit Dalam (Sp.PD)',
        'Spesialis Anak (Sp.A)',
        'Spesialis Bedah (Sp.B)',
        'Spesialis Kandungan (Sp.OG)',
        'Spesialis Jantung (Sp.JP)',
        'Dokter Gigi (drg.)',
        ];

        $nama = $faker->name();
        $email = $faker->unique()->safeEmail();

        return [
            'user_id' => User::factory()->state([
            'name' => 'dr. ' . $nama,
            'email' => $email,
            ]),
            'kode_dokter' => 'IMCDOK' . now()->format('Ymd') . '-' . $faker->unique()->numerify('###'),
            'nama_dokter' => 'dr. ' . $nama,
            'spesialisasi' => $faker->randomElement($spesialisasi),
            'no_str' => $faker->unique()->numerify('################'),
            'no_sip' => '446/' . $faker->unique()->numerify('####') . '/SIP-DR/' . date('Y'),
            'no_telepon' => $faker->phoneNumber(),
            'email' => $email,
            'alamat' => $faker->address(),
            'status_aktif' => $faker->boolean(90),
            //
        ];
    }
}

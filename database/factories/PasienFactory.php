<?php

namespace Database\Factories;

use App\Models\Pasien;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pasien>
 */
class PasienFactory extends Factory
{
    protected $model = Pasien::class;

    public function definition(): array

    {
        $tglLahir = fake()->date('Y-m-d', '-17 years');

        return [
            'nrm' => 'IMC-' .fake()->unique()->numerify('#######'),
            'nik' =>fake()->numerify('############'),
            //'nama_lengkap' =>fake('id_ID')->name(),
            'nama_depan' =>fake('id_ID')->name(),
            'nama_tengah' =>fake('id_ID')->name(),
            'nama_belakang' =>fake('id_ID')->name(),
           // 'tgl_lahir' =>fake()->dateTimeBetween('-80 years', '-1 year')->format('Y-m-d'),
            'tgl_lahir' => $tglLahir,
            'umur' => \Carbon\Carbon::parse($tglLahir)->age,
            'jenis_kelamin' =>fake()->randomElement(['L', 'P']),
            'tipe_darah' =>fake()->randomElement(['A', 'B', 'C', 'D']),
            //'status_perkawinan',
            'telp' =>fake()->randomNumber(9, true),
            'email' =>fake('id_ID')-> email(),
            'alamat' =>fake('id_ID')->address(),
            'kelurahan' =>fake('id_ID')->city(),
            'kecamatan' =>fake('id_ID')->city(),
            //'kota_kabupaten',
            'status' =>fake()->randomElement(['aktif', 'tidak aktif']),
            //'merged_into_patient_id'
        ];
    }
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

}

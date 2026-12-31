<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userUtama = User::first();

        if ($userUtama) {
            Dokter::factory()->create([
            'user_id' => $userUtama->id,
            'nama_dokter' => $userUtama->name,
            'email' => $userUtama->email,
            'spesialisasi' => 'Dokter Umum',
            'status_aktif' => true,
            ]);
        }

        Dokter::factory(100)->create();
        //
    }
}

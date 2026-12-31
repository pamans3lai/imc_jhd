<?php

namespace Database\Seeders;

use App\Models\Farmasi;
use App\Models\User;
use App\Models\Pasien;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Pasien::factory()->count(50)->create();

        // User::factory(10)->create();

        Pasien::factory()->create([
            //'nama_lengkap' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Farmasi::factory()->count(20)->create();

        User::firstOrCreate(
        ['email' => 'admin@admin.com'],
        [
            'name' => 'Manajer Klinik',
            'password' => bcrypt('password'),
        ]
        );

        $this->call([
        DokterSeeder::class,
        ]);
    }
}

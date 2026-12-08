<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SiteSeeder::class,
            BeritaSeeder::class,
            GaleriSeeder::class,
            EkskulSeeder::class,
            GuruSeeder::class,
            SiswaSeeder::class,
            JurusanSeeder::class,
            TestimoniSeeder::class,
            TentangSeeder::class,
            JadwalSeeder::class,
        ]);
    }
}

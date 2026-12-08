<?php

namespace Database\Seeders;

use App\Models\Tentang;
use Illuminate\Database\Seeder;

class TentangSeeder extends Seeder
{
    public function run(): void
    {
        Tentang::query()->firstOrCreate([], Tentang::defaults());
    }
}

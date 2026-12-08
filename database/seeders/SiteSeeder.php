<?php

namespace Database\Seeders;

use App\Models\Pesan;
use App\Models\Statistik;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        Statistik::query()->updateOrCreate(
            ['id' => 1],
            [
                'siswa' => 10000,
                'guru' => 35,
                'program' => 3,
                'kelas' => 18,
                'pengunjung' => '1.2K',
            ]
        );

        Pesan::query()->updateOrCreate(
            ['email' => 'budi@email.com', 'subjek' => 'Pendaftaran Siswa Baru'],
            [
                'nama' => 'Budi Santoso',
                'telp' => '0812-3456-7890',
                'pesan' => 'Saya ingin mendaftarkan anak saya.',
                'status' => 'baru',
            ]
        );
    }
}

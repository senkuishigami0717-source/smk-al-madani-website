<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama' => 'H. Kusdinar', 'jabatan' => 'Ketua Yayasan', 'gambar' => 'images/guru-1.jpg', 'urutan' => 1],
            ['nama' => 'H. Ucu Zaenal Arifin, S.IP', 'jabatan' => 'Kepala Sekolah', 'gambar' => 'images/guru-2.jpg', 'urutan' => 2],
            ['nama' => 'Drs. H. Cece Suharya, M.H.', 'jabatan' => 'Kabid Pendidikan', 'gambar' => 'images/guru-3.jpg', 'urutan' => 3],
            ['nama' => 'Keukeu Nuranti Utami, S.Pd', 'jabatan' => 'Wakil Kepala Sekolah', 'gambar' => 'images/guru-4.jpg', 'urutan' => 4],
            ['nama' => 'Dayep Hilman, S.Pd.I', 'jabatan' => 'Guru Bahasa Arab', 'gambar' => 'images/guru-5.jpg', 'urutan' => 5],
            ['nama' => 'Rina Marlina, S.Pd', 'jabatan' => 'Guru Matematika', 'gambar' => 'images/guru-6.jpg', 'urutan' => 6],
        ];

        foreach ($items as $item) {
            Guru::query()->updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}

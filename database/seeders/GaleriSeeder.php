<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['judul' => 'webdeveloper', 'kategori' => 'kegiatan', 'gambar' => 'images/galeri-webdeveloper.jpg'],
            ['judul' => 'Kegiatan Belajar Mengajar', 'kategori' => 'akademik', 'gambar' => 'images/galeri-1.jpg'],
            ['judul' => 'Upacara Bendera', 'kategori' => 'upacara', 'gambar' => 'images/galeri-2.jpg'],
            ['judul' => 'Praktik Perhotelan', 'kategori' => 'kegiatan', 'gambar' => 'images/galeri-3.jpg'],
            ['judul' => 'Simulasi Perkantoran', 'kategori' => 'akademik', 'gambar' => 'images/galeri-4.jpg'],
            ['judul' => 'Kelas Pemrograman', 'kategori' => 'akademik', 'gambar' => 'images/galeri-5.jpg'],
            ['judul' => 'Praktik Tata Boga', 'kategori' => 'kegiatan', 'gambar' => 'images/galeri-6.jpg'],
        ];

        foreach ($items as $item) {
            Galeri::query()->updateOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}

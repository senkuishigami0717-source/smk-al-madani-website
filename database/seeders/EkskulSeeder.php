<?php

namespace Database\Seeders;

use App\Models\Ekskul;
use Illuminate\Database\Seeder;

class EkskulSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama' => 'English Club', 'kategori' => 'Akademik', 'deskripsi' => 'Latih kemampuan bahasa Inggris.', 'gambar' => 'images/ekskul/english-club.png'],
            ['nama' => 'Pencak Silat', 'kategori' => 'Olahraga', 'deskripsi' => 'Seni bela diri tradisional.', 'gambar' => 'images/ekskul/pencak-silat.png'],
            ['nama' => 'Paduan Suara', 'kategori' => 'Seni', 'deskripsi' => 'Kembangkan bakat vokal.', 'gambar' => 'images/ekskul/paduan-suara.png'],
            ['nama' => 'Pramuka', 'kategori' => 'Organisasi', 'deskripsi' => 'Belajar kepemimpinan.', 'gambar' => 'images/ekskul/pramuka.png'],
            ['nama' => 'Futsal', 'kategori' => 'Olahraga', 'deskripsi' => 'Olahraga favorit.', 'gambar' => 'images/ekskul/futsal.png'],
            ['nama' => 'IRMA', 'kategori' => 'Keagamaan', 'deskripsi' => 'Ikatan Remaja Masjid Al-Madani.', 'gambar' => 'images/ekskul/irma.png'],
            ['nama' => 'PMR', 'kategori' => 'Sosial', 'deskripsi' => 'Palang Merah Remaja.', 'gambar' => 'images/ekskul/pmr.png'],
            ['nama' => 'Paskibra', 'kategori' => 'Organisasi', 'deskripsi' => 'Pasukan pengibar bendera.', 'gambar' => 'images/ekskul/paskibra.png'],
            ['nama' => 'Kesenian', 'kategori' => 'Seni', 'deskripsi' => 'Wadah kreativitas seni siswa.', 'gambar' => 'images/ekskul/kesenian.png'],
        ];

        foreach ($items as $item) {
            Ekskul::query()->updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}

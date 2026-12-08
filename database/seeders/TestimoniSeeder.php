<?php

namespace Database\Seeders;

use App\Models\Testimoni;
use Illuminate\Database\Seeder;

class TestimoniSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Rizky Ahmad',
                'jurusan' => 'PPLG',
                'angkatan' => '2020',
                'isi' => 'Sekolah ini benar-benar membekali saya dengan keterampilan yang berguna. Sekarang saya sudah bekerja di perusahaan teknologi ternama berkat ilmu dari SMK Al-Madani.',
                'urutan' => 1,
                'aktif' => true,
            ],
            [
                'nama' => 'Siti Dewi',
                'jurusan' => 'MPLB',
                'angkatan' => '2019',
                'isi' => 'Guru-gurunya sangat perhatian dan kompeten. Saya banyak belajar tentang kedisiplinan dan kerja sama selama bersekolah di sini. Terima kasih SMK Al-Madani!',
                'urutan' => 2,
                'aktif' => true,
            ],
            [
                'nama' => 'Andi Firmansyah',
                'jurusan' => 'PH',
                'angkatan' => '2021',
                'isi' => 'Fasilitas dan lingkungan sekolah sangat mendukung untuk belajar. Saya bangga menjadi bagian dari keluarga besar SMK Al-Madani Garut.',
                'urutan' => 3,
                'aktif' => true,
            ],
        ];

        foreach ($items as $item) {
            Testimoni::query()->updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}

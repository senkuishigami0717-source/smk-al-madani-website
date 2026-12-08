<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Penerimaan Peserta Didik Baru 2026 Telah Dibuka',
                'kategori' => 'PENGUMUMAN',
                'tanggal' => '2026-01-15',
                'ringkasan' => 'Pendaftaran siswa baru resmi dibuka.',
                'gambar' => 'images/galeri-3.jpg',
                'konten' => '<p>Penerimaan Peserta Didik Baru (PPDB) SMK Al-Madani Garut tahun 2026 resmi dibuka. Calon peserta didik dapat melakukan pendaftaran secara online melalui halaman kontak atau datang langsung ke sekolah.</p><p>Program keahlian yang tersedia: MPLB, PPLG, dan Perhotelan.</p>',
                'status' => 'published',
                'penulis' => 'Admin',
            ],
            [
                'judul' => 'Siswa PPLG Juara 1 Lomba Coding Nasional',
                'kategori' => 'PRESTASI',
                'tanggal' => '2026-01-10',
                'ringkasan' => 'Selamat! Perwakilan siswa kami juara 1.',
                'gambar' => 'images/galeri-2.jpg',
                'konten' => '<p>Kabar membanggakan datang dari jurusan Pengembangan Perangkat Lunak dan Gim (PPLG). Perwakilan siswa SMK Al-Madani Garut berhasil meraih juara 1 pada Lomba Coding Nasional.</p><p>Prestasi ini menjadi bukti kualitas pembelajaran berbasis proyek di sekolah kami.</p>',
                'status' => 'published',
                'penulis' => 'Admin',
            ],
            [
                'judul' => 'Kunjungan Industri ke PT Telkom Indonesia',
                'kategori' => 'KEGIATAN',
                'tanggal' => '2026-01-05',
                'ringkasan' => 'Siswa kelas XI kunjungan industri.',
                'gambar' => 'images/galeri-3.jpg',
                'konten' => '<p>Siswa kelas XI melaksanakan kunjungan industri ke PT Telkom Indonesia. Kegiatan ini bertujuan memperkenalkan dunia kerja dan teknologi kepada siswa.</p><p>Kunjungan berjalan sukses dan siswa mendapatkan pengalaman berharga.</p>',
                'status' => 'published',
                'penulis' => 'Admin',
            ],
        ];

        foreach ($items as $item) {
            Berita::query()->updateOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}

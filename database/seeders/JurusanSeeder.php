<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'slug' => 'mplb',
                'nama' => 'MPLB',
                'nama_lengkap' => 'Manajemen Perkantoran dan Layanan Bisnis',
                'kode' => 'MPLB-001',
                'durasi' => '3 Tahun',
                'akreditasi' => 'A',
                'kuota' => '36 Siswa',
                'logo' => 'images/logo-jurusan/mplb.png',
                'hero_image' => 'images/mplb.jpg',
                'deskripsi' => 'Jurusan Manajemen Perkantoran dan Layanan Bisnis (MPLB) mempersiapkan siswa untuk menjadi tenaga administrasi profesional yang menguasai teknologi perkantoran modern, kearsipan digital, korespondensi bisnis, dan pelayanan prima.',
                'kompetensi' => [
                    'Mengelola dokumen dan kearsipan digital',
                    'Menangani korespondensi bisnis',
                    'Mengoperasikan aplikasi perkantoran (Word, Excel, PowerPoint)',
                    'Mengelola administrasi keuangan dasar',
                    'Memberikan pelayanan prima kepada pelanggan',
                ],
                'karier' => ['Sekretaris Profesional', 'Staf Administrasi', 'Resepsionis Kantor', 'Staf Personalia', 'Customer Service'],
                'fasilitas' => ['Lab Komputer Ber-AC', 'Ruang Simulasi Perkantoran', 'Ruang Praktik Kearsipan', 'Ruang Rapat Mini'],
                'urutan' => 1,
            ],
            [
                'slug' => 'pplg',
                'nama' => 'PPLG',
                'nama_lengkap' => 'Pengembangan Perangkat Lunak dan Gim',
                'kode' => 'PPLG-002',
                'durasi' => '3 Tahun',
                'akreditasi' => 'A',
                'kuota' => '36 Siswa',
                'logo' => 'images/logo-jurusan/pplg.png',
                'hero_image' => 'images/pplg.jpg',
                'deskripsi' => 'Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG) mempersiapkan siswa menjadi programmer profesional, developer aplikasi web & mobile, serta pengembang game. Siswa dilatih coding, desain UI/UX, database, dan algoritma.',
                'kompetensi' => [
                    'Pemrograman Web (HTML, CSS, JavaScript, PHP)',
                    'Pemrograman Mobile (Android/iOS)',
                    'Pengembangan Game (Unity, Godot)',
                    'Basis Data (MySQL, Firebase)',
                    'Desain UI/UX Modern',
                ],
                'karier' => ['Web Developer', 'Mobile App Developer', 'Game Developer', 'UI/UX Designer', 'Database Administrator'],
                'fasilitas' => ['Lab Komputer High-Spec', 'Internet Cepat (Fiber Optik)', 'Ruang Coding Nyaman', 'Server Development'],
                'urutan' => 2,
            ],
            [
                'slug' => 'ph',
                'nama' => 'PH',
                'nama_lengkap' => 'Perhotelan',
                'kode' => 'PH-003',
                'durasi' => '3 Tahun',
                'akreditasi' => 'A',
                'kuota' => '36 Siswa',
                'logo' => 'images/logo-jurusan/ph.png',
                'hero_image' => 'images/ph.jpg',
                'deskripsi' => 'Jurusan Perhotelan (PH) mempersiapkan siswa untuk menjadi tenaga profesional di industri pariwisata dan perhotelan. Siswa dibekali keterampilan front office, housekeeping, food & beverage service, tata boga, serta pelayanan tamu.',
                'kompetensi' => [
                    'Front Office & Resepsionis Hotel',
                    'Housekeeping & Tata Graha',
                    'Food & Beverage Service',
                    'Tata Boga & Penyajian Makanan',
                    'Pelayanan Prima (Hospitality)',
                ],
                'karier' => ['Staf Hotel Berbintang', 'Resepsionis Profesional', 'Waiter/Waitress Restoran', 'Staf Cruise Ship', 'Tour Guide'],
                'fasilitas' => ['Ruang Simulasi Hotel', 'Dapur Praktik Standar Hotel', 'Restoran Mini', 'Ruang Laundry'],
                'urutan' => 3,
            ],
        ];

        foreach ($items as $item) {
            Jurusan::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}

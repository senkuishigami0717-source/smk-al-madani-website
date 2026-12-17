<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tentang extends Model
{
    use ClearsPublicCache;

    protected $fillable = [
        'judul',
        'paragraf',
        'gambar',
        'foto_kepsek',
        'visi',
        'misi',
        'sejarah',
        'fasilitas',
        'struktur',
    ];

    protected function casts(): array
    {
        return [
            'misi' => 'array',
            'sejarah' => 'array',
            'fasilitas' => 'array',
            'struktur' => 'array',
        ];
    }

    /**
     * Satu baris konten halaman "Tentang Kami".
     */
    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create(static::defaults());
    }

    public function getGambarUrlAttribute(): string
    {
        if (blank($this->gambar)) {
            return asset('images/hero-1.jpg');
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset($this->gambar);
    }

    /**
     * Paragraf dipisahkan oleh baris kosong.
     *
     * @return array<int, string>
     */
    public function getFotoKepsekUrlAttribute(): string
    {
        if (blank($this->foto_kepsek)) {
            return asset('images/kepala-sekolah.jpg');
        }

        if (Str::startsWith($this->foto_kepsek, ['http://', 'https://'])) {
            return $this->foto_kepsek;
        }

        return asset($this->foto_kepsek);
    }

    public function getParagrafListAttribute(): array
    {
        $text = trim((string) $this->paragraf);

        if ($text === '') {
            return [];
        }

        $items = preg_split('/\R\s*\R/u', $text) ?: [];

        return array_values(array_filter(array_map('trim', $items)));
    }

    public static function defaults(): array
    {
        return [
            'judul' => 'Tentang SMK AL-MADANI',
            'gambar' => 'images/hero-1.jpg',
            'foto_kepsek' => 'images/kepala-sekolah.jpg',
            'paragraf' => <<<'TEXT'
SMK Al-Madani Garut adalah sekolah menengah kejuruan swasta yang berlokasi di Jalan Raya Samarang No. 28, Kecamatan Samarang, Kabupaten Garut, Jawa Barat. Sekolah ini berdiri dengan tujuan mencetak generasi muda yang berkarakter, kuat, dan cerdas.

Dengan moto "Berkarya, Bekerja sama, Rasa Memiliki", kami berkomitmen menyelenggarakan pendidikan vokasi yang berkualitas, relevan dengan kebutuhan dunia industri, dan berlandaskan nilai-nilai keagamaan.

Didukung oleh tenaga pendidik profesional dan fasilitas modern, SMK Al-Madani terus berinovasi untuk menghasilkan lulusan yang siap kerja, siap wirausaha, dan siap melanjutkan pendidikan ke jenjang yang lebih tinggi.
TEXT,
            'visi' => 'Menjadi sekolah menengah kejuruan unggulan yang menghasilkan lulusan berkarakter, kompeten, berdaya saing global, dan berjiwa wirausaha.',
            'misi' => [
                'Menyelenggarakan pendidikan vokasi berkualitas.',
                'Mengembangkan karakter peserta didik yang religius.',
                'Membangun kemitraan dengan dunia industri.',
                'Mengembangkan jiwa wirausaha siswa.',
                'Memanfaatkan teknologi dalam pembelajaran.',
            ],
            'sejarah' => [
                ['tahun' => '2010', 'judul' => 'Pendirian Sekolah', 'deskripsi' => 'SMK Al-Madani Garut didirikan oleh Yayasan Al-Madani dengan visi mencetak generasi muda yang terampil dan berkarakter.'],
                ['tahun' => '2015', 'judul' => 'Akreditasi A', 'deskripsi' => 'Meraih akreditasi A dari BAN-SM sebagai bentuk pengakuan atas kualitas pendidikan yang kami selenggarakan.'],
                ['tahun' => '2020', 'judul' => 'Penambahan Program Keahlian', 'deskripsi' => 'Membuka program keahlian baru PPLG untuk menjawab kebutuhan industri digital.'],
                ['tahun' => '2024', 'judul' => 'Kemitraan Internasional', 'deskripsi' => 'Menjalin kerja sama dengan beberapa perusahaan teknologi dan hotel untuk program PKL siswa.'],
            ],
            'fasilitas' => [
                ['nama' => 'Ruang Kelas Ber-AC', 'icon' => 'fa-school', 'warna' => '#3b82f6'],
                ['nama' => 'Lab Komputer', 'icon' => 'fa-laptop-code', 'warna' => '#22c55e'],
                ['nama' => 'Perpustakaan Digital', 'icon' => 'fa-book-reader', 'warna' => '#f97316'],
                ['nama' => 'Musholla', 'icon' => 'fa-mosque', 'warna' => '#0d9488'],
                ['nama' => 'Lapangan Olahraga', 'icon' => 'fa-basketball-ball', 'warna' => '#ea580c'],
                ['nama' => 'Ruang Praktik Perhotelan', 'icon' => 'fa-bed', 'warna' => '#a855f7'],
                ['nama' => 'Kantin Sehat', 'icon' => 'fa-utensils', 'warna' => '#ef4444'],
                ['nama' => 'LAB MPLB', 'icon' => 'fa-briefcase', 'warna' => '#ca8a04'],
            ],
            'struktur' => [
                ['inisial' => 'KS', 'jabatan' => 'Kepala Sekolah', 'keterangan' => 'Pimpinan tertinggi sekolah', 'warna' => '#1e3a8a'],
                ['inisial' => 'WK', 'jabatan' => 'Wakil Kepala', 'keterangan' => 'Bidang Kurikulum & Kesiswaan', 'warna' => '#15803d'],
                ['inisial' => 'KK', 'jabatan' => 'Kepala Program', 'keterangan' => 'MPLB, PPLG, & PH', 'warna' => '#9f1239'],
                ['inisial' => 'BK', 'jabatan' => 'Guru BK', 'keterangan' => 'Bimbingan Konseling Siswa', 'warna' => '#f97316'],
            ],
        ];
    }
}

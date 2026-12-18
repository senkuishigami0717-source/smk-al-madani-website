<?php

namespace App\Models;

use App\Services\ImageService;
use App\Traits\ClearsPublicCache;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Ekskul extends Model
{
    use ClearsPublicCache, HasSlug;

    public const STATUS_PENDAFTARAN = ['Buka Pendaftaran', 'Tutup Pendaftaran', 'Segera Dibuka'];

    public const DEFAULT_PEMBINA = 'Tim Kesiswaan';

    public const DEFAULT_JADWAL = 'Lihat Pengumuman';

    public const DEFAULT_KEGIATAN = [
        'Latihan rutin mingguan',
        'Persiapan lomba / turnamen',
        'Evaluasi dan pembinaan anggota',
    ];

    public const DEFAULT_PRESTASI = [
        'Prestasi tingkat sekolah',
        'Prestasi tingkat kabupaten/kota',
        'Prestasi tingkat provinsi/nasional (jika ada)',
    ];

    public const DEFAULT_MANFAAT = [
        'Mengembangkan Bakat',
        'Melatih Kerja Sama Tim',
        'Menambah Pengalaman',
        'Mengisi Waktu Luang',
    ];

    protected $fillable = [
        'nama',
        'slug',
        'kategori',
        'deskripsi',
        'gambar',
        'pembina',
        'jadwal',
        'status_pendaftaran',
        'kegiatan_rutin',
        'prestasi',
        'manfaat',
        'kontak_pendaftaran',
    ];

    public function slugSource(): string
    {
        return 'nama';
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'ekskul_id');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(EkskulFoto::class)->orderBy('urutan')->orderBy('id');
    }

    public function getProfilLengkapAttribute(): bool
    {
        return filled($this->nama)
            && filled($this->kategori)
            && filled($this->deskripsi)
            && filled($this->gambar)
            && filled($this->pembina)
            && filled($this->jadwal)
            && filled($this->kegiatan_rutin)
            && filled($this->prestasi);
    }

    /**
     * Checklist kelengkapan profil untuk dashboard ekskul.
     *
     * @return array<int, array{label: string, done: bool}>
     */
    public function getChecklistProfilAttribute(): array
    {
        return [
            ['label' => 'Nama ekskul', 'done' => filled($this->nama)],
            ['label' => 'Kategori', 'done' => filled($this->kategori)],
            ['label' => 'Deskripsi', 'done' => filled($this->deskripsi)],
            ['label' => 'Pembina & jadwal', 'done' => filled($this->pembina) && filled($this->jadwal)],
            ['label' => 'Kegiatan rutin & prestasi', 'done' => filled($this->kegiatan_rutin) && filled($this->prestasi)],
            ['label' => 'Manfaat ikut ekskul', 'done' => filled($this->manfaat)],
            ['label' => 'Foto / logo ekskul', 'done' => filled($this->gambar)],
            ['label' => 'Galeri foto kegiatan', 'done' => $this->punyaGaleri()],
        ];
    }

    public function getPembinaTampilAttribute(): string
    {
        return filled($this->pembina) ? $this->pembina : self::DEFAULT_PEMBINA;
    }

    public function getJadwalTampilAttribute(): string
    {
        return filled($this->jadwal) ? $this->jadwal : self::DEFAULT_JADWAL;
    }

    public function getStatusTampilAttribute(): string
    {
        return filled($this->status_pendaftaran) ? $this->status_pendaftaran : 'Buka Pendaftaran';
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status_tampil) {
            'Tutup Pendaftaran' => 'ekskul-status-tutup',
            'Segera Dibuka' => 'ekskul-status-segera',
            default => 'ekskul-status-buka',
        };
    }

    /**
     * @return array<int, string>
     */
    public function getKegiatanRutinListAttribute(): array
    {
        return $this->parseList($this->kegiatan_rutin, self::DEFAULT_KEGIATAN);
    }

    /**
     * @return array<int, string>
     */
    public function getPrestasiListAttribute(): array
    {
        return $this->parseList($this->prestasi, self::DEFAULT_PRESTASI);
    }

    /**
     * @return array<int, string>
     */
    public function getManfaatListAttribute(): array
    {
        return $this->parseList($this->manfaat, self::DEFAULT_MANFAAT);
    }

    /**
     * @param  array<int, string>  $default
     * @return array<int, string>
     */
    private function parseList(?string $text, array $default): array
    {
        if (blank($text)) {
            return $default;
        }

        $items = collect(preg_split('/\r\n|\r|\n/', $text) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter(fn (string $line) => $line !== '')
            ->values()
            ->all();

        return $items !== [] ? $items : $default;
    }

    private function punyaGaleri(): bool
    {
        if ($this->fotos_count !== null) {
            return (int) $this->fotos_count > 0;
        }

        return $this->fotos()->exists();
    }

    public function getGambarUrlAttribute(): string
    {
        if (blank($this->gambar)) {
            return asset('images/logo.png');
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset($this->gambar);
    }

    /**
     * Logo dengan latar gelap (mis. JPG berlatar hitam) ditampilkan sebagai
     * kartu gelap agar tidak membentuk kotak hitam di dalam kartu putih.
     */
    public function getLogoGelapAttribute(): bool
    {
        return app(ImageService::class)->hasDarkBackground($this->gambar);
    }

    public function getKategoriSlugAttribute(): string
    {
        return Str::slug($this->kategori ?: 'lainnya');
    }

    public function getKategoriLabelAttribute(): string
    {
        return Str::upper($this->kategori ?: 'LAINNYA');
    }

    public function getWarnaHeroAttribute(): string
    {
        return match ($this->kategori) {
            'Akademik' => '#1e3a8a',
            'Olahraga' => '#15803d',
            'Seni' => '#9f1239',
            'Organisasi' => '#6b7280',
            'Keagamaan' => '#14b8a6',
            'Sosial' => '#f97316',
            default => '#1e3a8a',
        };
    }
}

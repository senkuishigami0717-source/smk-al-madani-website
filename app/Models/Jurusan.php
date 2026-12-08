<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Jurusan extends Model
{
    use ClearsPublicCache, HasSlug;

    protected $fillable = [
        'slug',
        'nama',
        'nama_lengkap',
        'kode',
        'durasi',
        'akreditasi',
        'kuota',
        'logo',
        'hero_image',
        'deskripsi',
        'kompetensi',
        'karier',
        'fasilitas',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'kompetensi' => 'array',
            'karier' => 'array',
            'fasilitas' => 'array',
        ];
    }

    public function slugSource(): string
    {
        return 'nama';
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->resolveImage($this->logo, 'images/logo-jurusan/mplb.png');
    }

    public function getHeroUrlAttribute(): string
    {
        return $this->resolveImage($this->hero_image, 'images/mplb.jpg');
    }

    protected function resolveImage(?string $path, string $fallback): string
    {
        if (blank($path)) {
            return asset($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset($path);
    }
}

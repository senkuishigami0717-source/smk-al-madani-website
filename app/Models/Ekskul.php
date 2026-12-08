<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ekskul extends Model
{
    use ClearsPublicCache, HasSlug;

    protected $fillable = ['nama', 'slug', 'kategori', 'deskripsi', 'gambar'];

    public function slugSource(): string
    {
        return 'nama';
    }

    public function getGambarUrlAttribute(): string
    {
        if (blank($this->gambar)) {
            return asset('images/ekskul/english-club.png');
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset($this->gambar);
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

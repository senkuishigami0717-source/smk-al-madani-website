<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use ClearsPublicCache, HasSlug;

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'tanggal',
        'ringkasan',
        'gambar',
        'konten',
        'status',
        'penulis',
        'views',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'views' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function getGambarUrlAttribute(): string
    {
        if (blank($this->gambar)) {
            return asset('images/galeri-1.jpg');
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset($this->gambar);
    }

    public function getTanggalLabelAttribute(): string
    {
        return $this->tanggal?->translatedFormat('d F Y') ?? '-';
    }

    public function getKategoriSlugAttribute(): string
    {
        return Str::slug($this->kategori ?: 'umum');
    }

    public function getKategoriLabelAttribute(): string
    {
        return Str::upper($this->kategori ?: 'UMUM');
    }

    public function getWaktuBacaAttribute(): int
    {
        $text = trim(strip_tags($this->konten ?? ''));
        $words = $text === '' ? 0 : count(preg_split('/\s+/u', $text) ?: []);

        return max(1, (int) ceil($words / 200));
    }

    public function getRingkasanTextAttribute(): string
    {
        if (filled($this->ringkasan)) {
            return $this->ringkasan;
        }

        return Str::limit(trim(strip_tags($this->konten ?? '')), 140);
    }
}

<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Galeri extends Model
{
    use ClearsPublicCache;

    protected $fillable = ['judul', 'kategori', 'gambar'];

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

    public function getKategoriSlugAttribute(): string
    {
        return Str::slug($this->kategori ?: 'kegiatan');
    }

    public function getKategoriLabelAttribute(): string
    {
        return Str::upper($this->kategori ?: 'KEGIATAN');
    }
}

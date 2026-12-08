<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guru extends Model
{
    use ClearsPublicCache;

    protected $fillable = ['nama', 'jabatan', 'gambar', 'urutan'];

    public function getGambarUrlAttribute(): string
    {
        if (blank($this->gambar)) {
            return asset('images/guru-1.jpg');
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset($this->gambar);
    }
}

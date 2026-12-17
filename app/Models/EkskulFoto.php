<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class EkskulFoto extends Model
{
    use ClearsPublicCache;

    protected $fillable = ['ekskul_id', 'gambar', 'keterangan', 'urutan'];

    public function ekskul(): BelongsTo
    {
        return $this->belongsTo(Ekskul::class);
    }

    public function getGambarUrlAttribute(): string
    {
        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset($this->gambar);
    }
}

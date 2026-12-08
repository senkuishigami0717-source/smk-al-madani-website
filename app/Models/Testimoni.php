<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Testimoni extends Model
{
    use ClearsPublicCache;

    protected $fillable = [
        'nama',
        'jurusan',
        'angkatan',
        'isi',
        'foto',
        'urutan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (blank($this->foto)) {
            return null;
        }

        if (Str::startsWith($this->foto, ['http://', 'https://'])) {
            return $this->foto;
        }

        return asset($this->foto);
    }

    public function getInisialAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->nama)) ?: [];
        $initials = '';

        foreach ($words as $word) {
            if ($word !== '') {
                $initials .= mb_strtoupper(mb_substr($word, 0, 1));
            }

            if (mb_strlen($initials) >= 2) {
                break;
            }
        }

        return $initials ?: 'AL';
    }

    public function getWarnaAttribute(): string
    {
        $colors = ['#3b82f6', '#22c55e', '#f97316', '#a855f7', '#0ea5e9', '#ef4444'];

        return $colors[crc32((string) $this->nama) % count($colors)];
    }

    public function getKeteranganAttribute(): string
    {
        $parts = [];

        if (filled($this->jurusan)) {
            $parts[] = 'Alumni '.$this->jurusan;
        }

        if (filled($this->angkatan)) {
            $parts[] = 'Angkatan '.$this->angkatan;
        }

        return implode(' - ', $parts) ?: 'Alumni';
    }
}

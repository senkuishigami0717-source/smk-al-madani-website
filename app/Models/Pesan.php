<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $fillable = ['nama', 'email', 'telp', 'subjek', 'pesan', 'status', 'tanggal'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
        ];
    }

    public function scopeBaru($query)
    {
        return $query->where('status', 'baru');
    }

    public function getInisialAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->nama)) ?: [];
        $initials = '';

        foreach ($words as $word) {
            if ($word !== '') {
                $initials .= mb_strtoupper(mb_substr($word, 0, 1));
            }
            if (mb_strlen($initials) >= 2) {
                break;
            }
        }

        return $initials !== '' ? $initials : 'P';
    }

    public function getTanggalLabelAttribute(): string
    {
        return $this->tanggal?->translatedFormat('d F Y, H:i') ?? '-';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    protected $fillable = [
        'guru_email',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kelas',
        'mapel',
        'ruang',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_email', 'email');
    }

    public function scopeUrutHari(Builder $query): Builder
    {
        $cases = collect(self::HARI)
            ->map(fn (string $hari, int $index): string => "WHEN '{$hari}' THEN {$index}")
            ->implode(' ');

        return $query
            ->orderByRaw("CASE hari {$cases} ELSE 99 END")
            ->orderBy('jam_mulai');
    }

    public static function hariIni(): string
    {
        return self::HARI[now()->dayOfWeekIso - 1] ?? 'Senin';
    }

    public function getJamAttribute(): string
    {
        return substr((string) $this->jam_mulai, 0, 5).' - '.substr((string) $this->jam_selesai, 0, 5);
    }

    public function getJamMulaiInputAttribute(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function getJamSelesaiInputAttribute(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }
}

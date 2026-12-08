<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $fillable = ['nis', 'nama', 'kelas', 'jurusan', 'jenis_kelamin'];

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getPersentaseHadirAttribute(): int
    {
        $total = $this->absensis_count ?? $this->absensis()->count();

        if ($total === 0) {
            return 100;
        }

        $hadir = $this->absensis_hadir_count ?? $this->absensis()->where('status', 'hadir')->count();

        return (int) round(($hadir / $total) * 100);
    }
}

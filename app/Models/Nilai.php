<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    protected $fillable = ['siswa_id', 'mapel', 'tugas', 'uts', 'uas', 'semester', 'guru_email'];

    protected function casts(): array
    {
        return [
            'tugas' => 'integer',
            'uts' => 'integer',
            'uas' => 'integer',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function getNilaiAkhirAttribute(): int
    {
        return (int) round(($this->tugas + $this->uts + $this->uas) / 3);
    }

    public function getStatusWarnaAttribute(): string
    {
        return match (true) {
            $this->nilai_akhir >= 80 => 'success',
            $this->nilai_akhir >= 70 => 'warning',
            default => 'danger',
        };
    }
}

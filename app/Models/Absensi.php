<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $fillable = ['siswa_id', 'tanggal', 'status', 'guru_email'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function getStatusWarnaAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'success',
            'izin', 'sakit' => 'warning',
            default => 'danger',
        };
    }
}

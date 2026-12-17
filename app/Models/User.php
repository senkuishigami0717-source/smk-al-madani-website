<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'ekskul_id',
        'jabatan',
        'status',
        'foto',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class, 'guru_email', 'email');
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class, 'guru_email', 'email');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'guru_email', 'email');
    }

    public function ekskul(): BelongsTo
    {
        return $this->belongsTo(Ekskul::class, 'ekskul_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isKepsek(): bool
    {
        return $this->role === 'kepsek';
    }

    public function isPengguna(): bool
    {
        return $this->role === 'pengguna';
    }

    public function isEkskul(): bool
    {
        return $this->role === 'ekskul';
    }

    public function getAvatarAttribute(): string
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

        return $initials !== '' ? $initials : 'US';
    }

    public function getNamaDepanAttribute(): string
    {
        $nama = str_replace(',', '', trim($this->nama));

        return explode(' ', $nama)[0] ?: $this->nama;
    }

    public function getDashboardRouteAttribute(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'guru' => route('guru.dashboard'),
            'kepsek' => route('kepsek.dashboard'),
            'ekskul' => route('ekskul.dashboard'),
            default => route('home'),
        };
    }

    /**
     * Keep nilai/absensi ownership in sync when a user changes their email.
     */
    public function moveEmailReferences(string $oldEmail): void
    {
        if ($oldEmail === $this->email) {
            return;
        }

        Nilai::query()->where('guru_email', $oldEmail)->update(['guru_email' => $this->email]);
        Absensi::query()->where('guru_email', $oldEmail)->update(['guru_email' => $this->email]);
        Jadwal::query()->where('guru_email', $oldEmail)->update(['guru_email' => $this->email]);
    }
}

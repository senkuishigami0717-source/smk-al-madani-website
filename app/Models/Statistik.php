<?php

namespace App\Models;

use App\Traits\ClearsPublicCache;
use Illuminate\Database\Eloquent\Model;

class Statistik extends Model
{
    use ClearsPublicCache;

    protected $fillable = ['siswa', 'guru', 'program', 'kelas', 'pengunjung'];

    protected function casts(): array
    {
        return [
            'siswa' => 'integer',
            'guru' => 'integer',
            'program' => 'integer',
            'kelas' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'siswa' => 0,
            'guru' => 0,
            'program' => 0,
            'kelas' => 0,
            'pengunjung' => '0',
        ]);
    }
}

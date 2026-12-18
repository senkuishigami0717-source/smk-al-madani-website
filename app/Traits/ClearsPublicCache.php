<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait ClearsPublicCache
{
    protected static function bootClearsPublicCache(): void
    {
        static::saved(fn () => static::flushPublicCache());
        static::deleted(fn () => static::flushPublicCache());
    }

    public static function flushPublicCache(): void
    {
        foreach ([
            'home.statistik',
            'home.berita',
            'home.galeri',
            'home.hero',
            'home.ekskul',
            'home.guru',
            'home.jurusan',
            'home.testimoni',
            'tentang.content',
            'sitemap',
        ] as $key) {
            Cache::forget($key);
        }
    }
}

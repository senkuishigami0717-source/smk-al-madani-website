<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model): void {
            $source = $model->{$model->slugSource()};

            if (blank($model->slug) || ($model->isDirty($model->slugSource()) && ! $model->isDirty('slug'))) {
                $model->slug = $model->makeUniqueSlug($source);
            }
        });
    }

    public function slugSource(): string
    {
        return 'judul';
    }

    public function makeUniqueSlug(string $value): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $counter = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists()) {
            $slug = $base.'-'.(++$counter);
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

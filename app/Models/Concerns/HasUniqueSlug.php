<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::creating(function ($model): void {
            $source = $model->slug ?: $model->{$model->slugSource()};
            $model->slug = static::makeUniqueSlug((string) $source, null);
        });

        static::updating(function ($model): void {
            if ($model->isDirty('slug') || blank($model->slug)) {
                $source = $model->slug ?: $model->{$model->slugSource()};
                $model->slug = static::makeUniqueSlug((string) $source, $model->getKey());
            }
        });
    }

    protected function slugSource(): string
    {
        return 'title';
    }

    /**
     * Buat slug unik dari teks sumber. Jika sudah dipakai record lain,
     * tambahkan akhiran -2, -3, dan seterusnya (aman untuk MySQL & PostgreSQL).
     */
    public static function makeUniqueSlug(string $source, mixed $ignoreId = null): string
    {
        $base = Str::slug($source);
        $base = $base === '' ? 'konten' : rtrim(substr($base, 0, 180), '-');

        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}

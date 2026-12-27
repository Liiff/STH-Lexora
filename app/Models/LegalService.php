<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'slug', 'icon', 'short_description', 'description', 'hero_description',
    'scope', 'requirements', 'schedule', 'contact', 'notes',
    'image_path', 'image_alt', 'is_active',
])]
class LegalService extends Model
{
    use HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}

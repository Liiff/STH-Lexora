<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'slug', 'category', 'description',
    'image_path', 'image_alt', 'is_prominent',
])]
class Facility extends Model
{
    use HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'is_prominent' => 'boolean',
        ];
    }

    protected function slugSource(): string
    {
        return 'name';
    }
}

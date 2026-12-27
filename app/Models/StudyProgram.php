<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'slug', 'degree', 'description', 'hero_description',
    'image_path', 'image_alt', 'detail',
])]
class StudyProgram extends Model
{
    use HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'detail' => 'array',
        ];
    }

    protected function slugSource(): string
    {
        return 'name';
    }
}

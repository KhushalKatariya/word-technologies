<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'summary',
    'description',
    'image_path',
    'specifications',
    'features',
    'applications',
    'meta_title',
    'meta_description',
    'is_published',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'features' => 'array',
            'applications' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

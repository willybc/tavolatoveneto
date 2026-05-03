<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'image_path', 'layout_variant', 'sort_order', 'is_visible'])]
class CollectionPageItem extends Model
{
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'description' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

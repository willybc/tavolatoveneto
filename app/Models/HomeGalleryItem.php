<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['image_path', 'alt_text', 'layout_variant', 'image_position', 'sort_order', 'is_visible'])]
class HomeGalleryItem extends Model
{
    protected function casts(): array
    {
        return [
            'alt_text' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

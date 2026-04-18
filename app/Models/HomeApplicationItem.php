<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eyebrow', 'title', 'body', 'image_path', 'alignment', 'content_offset', 'image_position', 'overlay_variant', 'sort_order', 'is_visible'])]
class HomeApplicationItem extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'title' => 'array',
            'body' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

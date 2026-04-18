<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'image_path', 'image_position', 'sort_order', 'is_visible'])]
class HomeMaterialItem extends Model
{
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

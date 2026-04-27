<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['display_number', 'title', 'body', 'bullets', 'sort_order', 'is_visible'])]
class AboutSystemItem extends Model
{
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'body' => 'array',
            'bullets' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

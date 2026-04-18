<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['display_number', 'title', 'body', 'bullets', 'cta_label', 'cta_url', 'sort_order', 'is_visible'])]
class HomeForWhoItem extends Model
{
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'body' => 'array',
            'bullets' => 'array',
            'cta_label' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

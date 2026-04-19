<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'placement',
    'eyebrow',
    'start_text',
    'highlight_text',
    'end_text',
    'headline_first',
    'headline_second',
    'headline_third_prefix',
    'note_first',
    'note_second',
    'note_third',
    'sort_order',
    'is_visible',
])]
class HomePhrase extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'start_text' => 'array',
            'highlight_text' => 'array',
            'end_text' => 'array',
            'headline_first' => 'array',
            'headline_second' => 'array',
            'headline_third_prefix' => 'array',
            'note_first' => 'array',
            'note_second' => 'array',
            'note_third' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

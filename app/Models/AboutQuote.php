<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['start_text', 'highlight_text', 'end_text', 'is_visible'])]
class AboutQuote extends Model
{
    protected function casts(): array
    {
        return [
            'start_text' => 'array',
            'highlight_text' => 'array',
            'end_text' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

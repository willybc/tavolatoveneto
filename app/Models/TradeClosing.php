<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eyebrow', 'headline_line_one', 'headline_line_two', 'headline_prefix', 'headline_emphasis', 'is_visible'])]
class TradeClosing extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'headline_line_one' => 'array',
            'headline_line_two' => 'array',
            'headline_prefix' => 'array',
            'headline_emphasis' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}

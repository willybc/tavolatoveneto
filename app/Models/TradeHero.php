<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eyebrow', 'headline_line_one', 'headline_line_two', 'headline_line_three', 'headline_line_four', 'body', 'image_path', 'mobile_image_path', 'is_visible'])]
class TradeHero extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'headline_line_one' => 'array',
            'headline_line_two' => 'array',
            'headline_line_three' => 'array',
            'headline_line_four' => 'array',
            'body' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
